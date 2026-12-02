<?php
declare(strict_types=1);

namespace BusinessUsers\Infrastructure\Repository;

use BusinessUsers\Application\DTO\GroupRoleMembershipData;
use BusinessUsers\Domain\Repository\GroupRoleMembershipReader;
use Cake\Database\Connection;

final class OrmGroupRoleMembershipReader implements GroupRoleMembershipReader
{
    /** Read from the canonical BusinessUsers connection. */
    public function __construct(private Connection $db)
    {
    }

    /** Follow actual group membership and role links for the active subject. */
    public function findActiveGroupRoles(string $userId, int $tenantId, bool $lock = false): array
    {
        $rows = $this->db->execute(
            'SELECT tu.id, g.id AS group_id, r.id AS role_id FROM business_users_tenant_users tu '
            . 'JOIN users u ON u.id = tu.user_id '
            . 'JOIN business_users_tenants t ON t.id = tu.business_users_tenant_id '
            . 'JOIN business_users_group_members gm ON gm.business_users_tenant_user_id = tu.id '
            . 'JOIN business_users_groups g ON g.id = gm.business_users_group_id AND g.business_users_tenant_id = t.id '
            . 'JOIN business_users_group_roles gr ON gr.business_users_group_id = g.id '
            . 'JOIN business_users_roles r ON r.id = gr.business_users_role_id AND r.business_users_tenant_id = t.id '
            . 'WHERE tu.user_id = :user AND t.id = :tenant AND tu.status = :membership AND t.status = :status '
            . 'AND u.active = 1 AND g.is_active = 1 AND r.is_active = 1 ORDER BY g.id, r.id'
            . ($lock ? ' FOR SHARE' : ''),
            ['user' => $userId, 'tenant' => $tenantId, 'membership' => 'active', 'status' => 'active'],
        )->fetchAll('assoc');

        return array_map(
            static fn(array $row): GroupRoleMembershipData => new GroupRoleMembershipData(
                (int)$row['id'],
                $tenantId,
                (int)$row['group_id'],
                (int)$row['role_id'],
            ),
            $rows,
        );
    }
}
