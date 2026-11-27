<?php
declare(strict_types=1);

namespace BusinessUsers\Domain\Repository;

interface GroupRoleMembershipReader
{
    /** @return list<\BusinessUsers\Application\DTO\GroupRoleMembershipData> */
    public function findActiveGroupRoles(string $userId, int $tenantId): array;
}
