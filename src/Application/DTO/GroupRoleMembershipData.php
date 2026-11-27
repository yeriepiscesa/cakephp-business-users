<?php
declare(strict_types=1);

namespace BusinessUsers\Application\DTO;

/** Provenance of a role conferred by an active group membership. */
final readonly class GroupRoleMembershipData
{
    public string $source;

    /** Record the tenant membership and the specific group and role it confers. */
    public function __construct(
        public int $tenantUserId,
        public int $tenantId,
        public int $groupId,
        public int $roleId,
    ) {
        $this->source = 'group_role';
    }
}
