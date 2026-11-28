<?php
declare(strict_types=1);

return [
    'descriptor_version' => 1,
    'provider_key' => 'business_users',
    'provider_version' => '1',
    'modules' => [[
        'machine_name' => 'business_users_tenant_role_enums',
        'type' => 'api_endpoint',
        'labels' => ['en_US' => 'Tenant role reference', 'id_ID' => 'Referensi peran tenant'],
        'target' => [
            'methods' => ['GET'],
            'path' => '/api/business-users/v1/tenants/{tenantId}/roles/enums',
            'route' => 'businessUsersTenantRoleEnums',
        ],
        'binding' => 'businessusers.tenant_role_enums',
        'capabilities' => [
            'can_read' => ['permission_code' => 'businessusers.tenant_role_enums.read', 'action' => 'read'],
        ],
    ]],
];
