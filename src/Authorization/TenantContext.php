<?php
declare(strict_types=1);

namespace BusinessUsers\Authorization;

use Cake\Core\Configure;
use Psr\Http\Message\ServerRequestInterface;

final readonly class TenantContext
{
    public const string TARGET_ATTRIBUTE = 'platformRouteTarget';
    public const string ATTRIBUTE = 'platformTenantContext';

    /**
     * @param list<int> $directRoleIds
     * @param list<\BusinessUsers\Application\DTO\GroupRoleMembershipData> $groupRoles
     */
    public function __construct(
        public int $tenantId,
        public string $userId,
        public int $tenantUserId,
        public string $status,
        public string $audience,
        public array $directRoleIds,
        public array $groupRoles,
    ) {
    }

    /** Extract the restored workforce identifier. */
    public static function userId(ServerRequestInterface $request): ?string
    {
        $identity = $request->getAttribute('identity');
        $id = is_object($identity) && method_exists($identity, 'getIdentifier') ? $identity->getIdentifier() : null;

        return is_string($id) && $id !== '' ? $id : null;
    }

    /** Require a validated target when the host has configured platform domain resolution. */
    public static function isPlatform(ServerRequestInterface $request): bool
    {
        $target = $request->getAttribute(self::TARGET_ATTRIBUTE);
        if ($target === null) {
            return Configure::read('Platform.domains') !== null || $request->getAttribute(self::ATTRIBUTE) !== null;
        }

        return !is_array($target) || ($target['legacy'] ?? null) !== true;
    }

    /** Identify the two surfaces that use workforce membership. */
    public static function audience(ServerRequestInterface $request): ?string
    {
        $target = $request->getAttribute(self::TARGET_ATTRIBUTE);
        $surface = is_array($target) && ($target['legacy'] ?? null) === false ? $target['surface'] ?? null : null;

        return in_array($surface, ['tenant', 'workspace'], true) ? $surface : null;
    }

    /** Compare the validated target with every explicit selection. */
    public static function targetTenant(ServerRequestInterface $request, mixed ...$selections): ?int
    {
        if (self::audience($request) === null) {
            return null;
        }
        $id = $request->getAttribute(self::TARGET_ATTRIBUTE)['tenantId'] ?? null;

        return is_int($id) && $id > 0 ? self::agree($request, $id, ...$selections) : null;
    }

    /** Reconcile context when an adapter supplies another selection or reconstructs a request. */
    public static function fromRequest(ServerRequestInterface $request, mixed ...$selections): ?self
    {
        $context = $request->getAttribute(self::ATTRIBUTE);

        return $context instanceof self && $context->status === 'active'
            && $context->tenantId === self::targetTenant($request, ...$selections)
            && $context->audience === self::audience($request)
            && $context->userId === self::userId($request)
            ? $context
            : null;
    }

    /** Require a positive tenant ID and agreement across route, attribute and supplied selectors. */
    public static function agree(ServerRequestInterface $request, mixed ...$selections): ?int
    {
        $params = $request->getAttribute('params', []);
        $tenantId = null;
        $selections = [$params['tenantId'] ?? null, $request->getAttribute('menuBuilderTenantId'), ...$selections];
        foreach ($selections as $value) {
            if ($value === null) {
                continue;
            }
            $id = is_int($value) || is_string($value)
                ? filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
                : false;
            if ($id === false || ($tenantId !== null && $tenantId !== $id)) {
                return null;
            }
            $tenantId = $id;
        }

        return $tenantId;
    }
}
