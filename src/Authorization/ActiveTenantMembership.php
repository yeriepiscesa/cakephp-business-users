<?php
declare(strict_types=1);

namespace BusinessUsers\Authorization;

use BusinessUsers\Infrastructure\Repository\OrmGroupRoleMembershipReader;
use Cake\Database\Connection;
use Cake\Datasource\FactoryLocator;

final class ActiveTenantMembership
{
    private Connection $db;

    /** Use the same datasource as the canonical tenant membership tables. */
    public function __construct()
    {
        $this->db = FactoryLocator::get('Table')->get('BusinessUsers.TenantUsers')->getConnection();
    }

    /** Check current account, tenant and membership status, including on legacy requests. */
    public function findId(int $tenantId, string $userId): ?int
    {
        $row = $this->db->execute(
            'SELECT tu.id FROM business_users_tenant_users tu '
            . 'JOIN users u ON u.id = tu.user_id '
            . 'JOIN business_users_tenants t ON t.id = tu.business_users_tenant_id '
            . "WHERE t.id = :tenant AND u.id = :user AND tu.status = 'active' AND t.status = 'active' AND u.active = 1",
            ['tenant' => $tenantId, 'user' => $userId],
        )->fetch('assoc');

        return $row ? (int)$row['id'] : null;
    }

    /** Build fresh provenance for an explicit tenant and actor, including for jobs and CLI. */
    public function context(int $tenantId, string $userId, string $audience = 'job'): ?TenantContext
    {
        if ($tenantId < 1 || $userId === '') {
            return null;
        }
        $read = function () use ($tenantId, $userId, $audience): ?TenantContext {
            $id = $this->findId($tenantId, $userId);
            if ($id === null) {
                return null;
            }
            $directRoles = $this->db->execute(
                'SELECT r.id FROM business_users_tenant_user_roles tur '
                . 'JOIN business_users_roles r ON r.id = tur.business_users_role_id '
                . 'WHERE tur.business_users_tenant_user_id = :member AND r.business_users_tenant_id = :tenant '
                . 'AND r.is_active = 1 ORDER BY r.id',
                ['member' => $id, 'tenant' => $tenantId],
            )->fetchAll('assoc');

            return new TenantContext(
                $tenantId,
                $userId,
                $id,
                'active',
                $audience,
                array_map('intval', array_column($directRoles, 'id')),
                (new OrmGroupRoleMembershipReader($this->db))->findActiveGroupRoles($userId, $tenantId),
            );
        };

        return $this->db->inTransaction() ? $read() : $this->db->transactional($read);
    }
}
