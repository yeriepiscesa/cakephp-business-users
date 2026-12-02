<?php
declare(strict_types=1);

namespace BusinessUsers\Authorization;

use Cake\Core\Configure;

final class TenantDelegation
{
    /**
     * Read the operator's binding to this incarnation of a tenant membership.
     *
     * @return list<string>|null An empty list permits membership reads only.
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
}
