<?php
declare(strict_types=1);

namespace BusinessUsers;

use BusinessUsers\Application\Port\PlatformUserRepositoryInterface;
use BusinessUsers\Application\Port\UserRoleProviderInterface;
use BusinessUsers\Application\UseCase\UpdateUserRole\UpdateUserRoleUseCase;
use BusinessUsers\Controller\Admin\UsersController;
use BusinessUsers\Domain\Repository\GroupRoleMembershipReader;
use BusinessUsers\Domain\Repository\TenantUserRepositoryInterface;
use BusinessUsers\Infrastructure\Adapter\EnumUserRoleProvider;
use BusinessUsers\Infrastructure\Repository\OrmGroupRoleMembershipReader;
use BusinessUsers\Infrastructure\Repository\OrmPlatformUserRepository;
use BusinessUsers\Infrastructure\Repository\OrmTenantUserRepository;
use Cake\Console\CommandCollection;
use Cake\Core\BasePlugin;
use Cake\Core\Configure;
use Cake\Core\ContainerInterface;
use Cake\Core\PluginApplicationInterface;
use Cake\Datasource\ConnectionManager;
use Cake\Http\MiddlewareQueue;
use Cake\Http\ServerRequest;
use Cake\ORM\TableRegistry;

/**
 * Plugin for BusinessUsers
 */
class BusinessUsersPlugin extends BasePlugin
{
    /**
     * Load all the plugin configuration and bootstrap logic.
     *
     * The host application is provided as an argument. This allows you to load
     * additional plugin dependencies, or attach events.
     *
     * @param \Cake\Core\PluginApplicationInterface $app The host application
     * @return void
     */
    public function bootstrap(PluginApplicationInterface $app): void
    {
        $adapters = (array)Configure::read('Menu.adminAdapters', []);
        $adapters[] = \BusinessUsers\Menu\AdminMenuAdapter::class;
        Configure::write('Menu.adminAdapters', array_values(array_unique($adapters)));

        $locator = TableRegistry::getTableLocator();
        foreach (['Users', 'CakeDC/Users.Users'] as $modelKey) {
            $locator->setConfig($modelKey, ['className' => 'BusinessUsers.Users']);
        }

        if (!$app->getPlugins()->has('CakeDC/Users')) {
            $extra = (array)Configure::read('Users.config');
            Configure::write('Users.config', array_values(array_unique(array_merge(
                ['BusinessUsers.users'],
                $extra,
            ))));
            $app->addPlugin(\CakeDC\Users\Plugin::class);
        }
    }

    /**
     * Add middleware for the plugin.
     *
     * @param \Cake\Http\MiddlewareQueue $middlewareQueue The middleware queue to update.
     * @return \Cake\Http\MiddlewareQueue
     */
    public function middleware(MiddlewareQueue $middlewareQueue): MiddlewareQueue
    {
        // Add your middlewares here
        $middlewareQueue->add(new \BusinessUsers\Middleware\BeforeLoginMiddleware());

        return $middlewareQueue;
    }

    /**
     * Add commands for the plugin.
     *
     * @param \Cake\Console\CommandCollection $commands The command collection to update.
     * @return \Cake\Console\CommandCollection
     */
    public function console(CommandCollection $commands): CommandCollection
    {
        // Add your commands here
        // remove this method hook if you don't need it

        $commands = parent::console($commands);

        return $commands;
    }

    /**
     * Register application container services.
     *
     * @param \Cake\Core\ContainerInterface $container The Container to update.
     * @return void
     * @link https://book.cakephp.org/5/en/development/dependency-injection.html#dependency-injection
     */
    public function services(ContainerInterface $container): void
    {
        // --- Cross-plugin ports (consumers depend on these interfaces only) ---

        // UserRoleProvider: returns platform role options for select inputs.
        $container->addShared(UserRoleProviderInterface::class, EnumUserRoleProvider::class);

        // PlatformUserRepository: low-level user-record operations.
        $container->addShared(PlatformUserRepositoryInterface::class, OrmPlatformUserRepository::class);

        // TenantUserRepository: membership lookup for cross-plugin consumers.
        $container->addShared(TenantUserRepositoryInterface::class, OrmTenantUserRepository::class);
        $container->addShared(
            GroupRoleMembershipReader::class,
            static fn(): GroupRoleMembershipReader => new OrmGroupRoleMembershipReader(
                ConnectionManager::get('default'),
            ),
        );

        // UpdateUserRole use case (injected into BusinessUsers\Controller\Admin\UsersController).
        $container->addShared(UpdateUserRoleUseCase::class)
            ->addArgument(PlatformUserRepositoryInterface::class);

        $container->add(UsersController::class)
            ->addArgument(ServerRequest::class)
            ->addArgument(UserRoleProviderInterface::class)
            ->addArgument(UpdateUserRoleUseCase::class);
    }
}
