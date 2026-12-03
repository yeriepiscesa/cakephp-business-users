<?php
declare(strict_types=1);

namespace BusinessUsers\Authorization;

use Cake\Http\Exception\ConflictException;
use Cake\Http\Exception\ForbiddenException;
use Cake\ORM\Table;
use Cake\Utility\Security;
use DateTimeImmutable;
use JsonException;

final class TenantInvitation
{
    /** Issue a short-lived code without looking up the recipient in the global directory. */
    public static function issue(TenantContext $actor, string $email): string
    {
        $payload = json_encode([
            $actor->tenantId, $actor->tenantUserId, $actor->userId,
            self::emailHash($email), time() + 86400,
        ], JSON_THROW_ON_ERROR);

        return bin2hex(Security::encrypt($payload, self::key()));
    }

    /** Decode a signed code for this tenant. The recipient and issuer are checked under lock at redemption. */
    public static function read(string $code, int $tenantId): array
    {
        if (strlen($code) > 1200 || !ctype_xdigit($code) || strlen($code) % 2 !== 0) {
            throw new ForbiddenException();
        }
        $payload = Security::decrypt(hex2bin($code), self::key());
        try {
            $invitation = $payload === null ? [] : json_decode($payload, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new ForbiddenException();
        }
        if (($invitation[0] ?? null) !== $tenantId || ($invitation[4] ?? 0) <= time()) {
            throw new ForbiddenException();
        }

        return $invitation;
    }

    /** Match the current authenticated account address without exposing it in the code. */
    public static function emailHash(string $email): string
    {
        return hash('sha256', strtolower(trim($email)));
    }

    /** Add a fresh, unprivileged membership on the caller's audited transaction. */
    public static function redeem(Table $memberships, array $invitation, array $authenticated): int
    {
        [$tenantId, $membershipId, $issuer, $emailHash, $expiry] = $invitation;
        $db = $memberships->getConnection();
        $grantor = TenantDelegation::lock($db, $tenantId, $issuer, 'memberships');
        $account = $db->execute(
            'SELECT email, password, role, is_superuser FROM users WHERE id = :id AND active = 1 LOCK IN SHARE MODE',
            ['id' => $authenticated['id']],
        )->fetch('assoc');
        if (
            !$account || $account['password'] !== $authenticated['password']
            || PlatformUserAuthorization::isSuperAdmin($account)
            || $grantor->tenantUserId !== $membershipId || $expiry <= time()
            || !hash_equals($emailHash, self::emailHash($account['email']))
        ) {
            throw new ForbiddenException();
        }
        $scope = ['business_users_tenant_id' => $tenantId, 'user_id' => $authenticated['id']];
        if ($memberships->exists($scope)) {
            throw new ConflictException();
        }
        $member = $memberships->newEmptyEntity()->set($scope + [
            'status' => 'active', 'is_owner' => false, 'created_by' => $issuer, 'modified_by' => $issuer,
            'joined' => new DateTimeImmutable(),
        ]);

        return (int)$memberships->saveOrFail($member)->get('id');
    }

    /** Derive a key limited to this token type. */
    private static function key(): string
    {
        return hash_hmac('sha256', 'BusinessUsers.tenantInvitation', Security::getSalt());
    }
}
