<?php
declare(strict_types=1);

namespace BusinessUsers\Controller\Tenant;

use BusinessUsers\Authorization\TenantContext;
use BusinessUsers\Authorization\TenantDelegation;
use BusinessUsers\Controller\AppController;
use Cake\Http\Exception\ForbiddenException;

final class MembershipsController extends AppController
{
    /** List only memberships in the authorized host tenant. */
    public function index(): void
    {
        $request = $this->getRequest();
        $request->allowMethod(['get']);
        $context = TenantContext::fromRequest($request);
        if ($context === null || TenantDelegation::targets($context) === null) {
            throw new ForbiddenException();
        }
        $query = $this->fetchTable('BusinessUsers.TenantUsers')->find()
            ->select(['TenantUsers.id', 'TenantUsers.status', 'email' => 'Users.email'])
            ->innerJoinWith('Users')
            ->where(['TenantUsers.business_users_tenant_id' => $context->tenantId])
            ->orderByAsc('TenantUsers.id');
        $this->set('memberships', $this->paginate($query, ['sortableFields' => []]));
    }
}
