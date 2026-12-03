<?php
declare(strict_types=1);

namespace BusinessUsers\Authorization;

use Cake\Core\Configure;
use Cake\Database\Connection;
use Cake\Http\Exception\ForbiddenException;

final class TenantDelegation
{
    /**
     * Read the operator's binding to this incarnation of a tenant membership.
     *
     * @return list<string>|null An empty list carries no capability targets.
     */
    public static function targets(TenantContext $context): ?array
    {
        $bindings = Configure::read('Platform.tenantDelegation');
        $binding = $bindings[$context->tenantId][$context->userId] ?? null;
        if (
            Configure::read('Platform.administration') !== true || $context->audience !== 'tenant'
            || $context->status !== 'active' || !is_array($binding)
            || ($binding['membership'] ?? null) !== $context->tenantUserId
            || !is_array($binding['targets'] ?? null) || !array_is_list($binding['targets'])
            || !array_all($binding['targets'], static fn(mixed $target): bool => is_string($target))
        ) {
            return null;
        }

        return $binding['targets'];
    }

    /** Check a separately reviewed tenant administration operation. */
    public static function allows(TenantContext $context, string $operation): bool
    {
        $binding = Configure::read('Platform.tenantDelegation')[$context->tenantId][$context->userId] ?? [];
        $operations = $binding['operations'] ?? [];

        return self::targets($context) !== null && is_array($operations) && in_array($operation, $operations, true);
    }

    /** Preserve membership-only enrollment when the operator approved no administration operations. */
    public static function canReadAdministration(TenantContext $context): bool
    {
        return (bool)self::targets($context) || array_any(
            ['memberships', 'groups', 'roles', 'profile'],
            static fn(string $operation): bool => self::allows($context, $operation),
        );
    }

    /** Lock the tenant before rechecking the reviewed membership during a write. */
    public static function lock(Connection $db, int $tenantId, string $userId, string $operation): TenantContext
    {
        $tenant = $db->execute(
            'SELECT status FROM business_users_tenants WHERE id = :tenant FOR UPDATE',
            ['tenant' => $tenantId],
        )->fetch('assoc');
        $member = $db->execute(
            'SELECT tu.id FROM business_users_tenant_users tu JOIN users u ON u.id = tu.user_id '
            . "WHERE tu.business_users_tenant_id = :tenant AND tu.user_id = :user AND tu.status = 'active' "
            . 'AND u.active = 1 LOCK IN SHARE MODE',
            ['tenant' => $tenantId, 'user' => $userId],
        )->fetch('assoc');
        if (($tenant['status'] ?? null) !== 'active' || !$member) {
            throw new ForbiddenException();
        }
        $context = new TenantContext($tenantId, $userId, (int)$member['id'], 'active', 'tenant', [], []);
        if (!self::allows($context, $operation)) {
            throw new ForbiddenException();
        }

        return $context;
    }
}
