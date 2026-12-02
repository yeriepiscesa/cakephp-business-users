<?php
declare(strict_types=1);

// The action returns global enum definitions without reading or changing tenant records.
$readReference = static fn(): bool => true;

return [
    'businessusers.tenant_role_enums' => [
        'actions' => ['read' => $readReference],
        'requests' => ['GET:tenantenums' => 'can_read'],
        'managed' => ['read' => ['check' => $readReference, 'delegable' => ['business_users_tenant_role_enums:can_read']]],
    ],
];
