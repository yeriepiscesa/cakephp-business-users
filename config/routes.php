<?php
declare(strict_types=1);

use Cake\Routing\RouteBuilder;

return static function (RouteBuilder $routes): void {
    $routes->scope('/', function (RouteBuilder $builder): void {
        $builder->post('/users/avatar', 'BusinessUsers.ProfilePhotos::upload');
        $builder->post('/users/avatar/remove', 'BusinessUsers.ProfilePhotos::remove');
        $builder->get('/users/avatar/{id}', 'BusinessUsers.ProfilePhotos::view')
            ->setPatterns(['id' => '[0-9a-fA-F-]{36}'])
            ->setPass(['id']);
        $builder->connect('/users/register', 'CakeDC/Users.Users::register');
        $builder->connect('/users/login', 'CakeDC/Users.Users::login');
        $builder->connect('/users/logout', 'CakeDC/Users.Users::logout');
        $builder->connect('/users/request-reset-password', 'CakeDC/Users.Users::requestResetPassword');
        $builder->connect('/users/request-login-link', 'CakeDC/Users.Users::requestLoginLink');
    });

    $routes->scope(
        '/business-users/profile-photos',
        ['plugin' => 'BusinessUsers', 'controller' => 'ProfilePhotos'],
        function (RouteBuilder $builder): void {
            $builder->connect('/upload', ['action' => 'upload']);
            $builder->connect('/remove', ['action' => 'remove']);
            $builder->connect('/view/{id}', ['action' => 'view'], ['pass' => ['id']]);
        },
    );

    $admin = ['plugin' => 'BusinessUsers', 'prefix' => 'Admin'];
    foreach (['/admin/users', '/admin/business-users/users'] as $path) {
        $routes->scope($path, $admin + ['controller' => 'Users'], function (RouteBuilder $builder): void {
            $builder->setExtensions(['json', 'xml']);
            $id = ['pass' => ['id']];

            $builder->connect('/', ['action' => 'index']);
            $builder->connect('/add', ['action' => 'add']);
            $builder->connect('/view/{id}', ['action' => 'view'], $id);
            $builder->connect('/edit/{id}', ['action' => 'edit'], $id);
            $builder->connect('/delete/{id}', ['action' => 'delete'], $id);
            $builder->connect('/profile', ['action' => 'profile']);
            $builder->connect('/profile/{id}', ['action' => 'profile'], $id);
            $builder->connect('/change-password', ['action' => 'changePassword']);
            $builder->connect('/change-password/{id}', ['action' => 'changePassword'], $id);
            $builder->connect(
                '/reset-one-time-password-authenticator/{id}',
                ['action' => 'resetOneTimePasswordAuthenticator'],
                $id,
            );
            $builder->connect('/update-role/{id}', ['action' => 'updateRole'], $id);
        });
    }

    $routes->scope('/admin/business-users', $admin, function (RouteBuilder $builder): void {
        $builder->setExtensions(['json', 'xml']);
        $id = ['id' => RouteBuilder::ID, 'pass' => ['id']];

        $controllers = [
            '/cities' => 'Cities',
            '/countries' => 'Countries',
            '/groups' => 'Groups',
            '/modules' => 'Modules',
            '/permissions' => 'Permissions',
            '/roles' => 'Roles',
            '/states' => 'States',
            '/tenants' => 'Tenants',
            '/tenant-users' => 'TenantUsers',
            '/user-lookups' => 'UserLookups',
        ];
        foreach ($controllers as $path => $controller) {
            $builder->scope($path, ['controller' => $controller], function (RouteBuilder $crud) use ($id): void {
                $crud->connect('/', ['action' => 'index']);
                $crud->connect('/lookup', ['action' => 'lookup']);
                $crud->connect('/add', ['action' => 'add']);
                $crud->connect('/view/{id}', ['action' => 'view'], $id);
                $crud->connect('/edit/{id}', ['action' => 'edit'], $id);
                $crud->connect('/delete/{id}', ['action' => 'delete'], $id);
            });
        }
    });

    $routes->scope(
        '/api/business-users/v1',
        ['plugin' => 'BusinessUsers', 'prefix' => 'Api/V1'],
        function (RouteBuilder $builder): void {
            $builder->setExtensions(['json']);

            $builder->get(
                '/tenants/{tenantId}/roles/enums',
                ['controller' => 'Roles', 'action' => 'tenantEnums'],
                'businessUsersTenantRoleEnums',
            )->setPatterns(['tenantId' => '[1-9][0-9]*']);

            $builder->get('/roles/enums', ['controller' => 'Roles', 'action' => 'enums']);
            $builder->get('/roles', ['controller' => 'Roles', 'action' => 'index']);
        },
    );
};
