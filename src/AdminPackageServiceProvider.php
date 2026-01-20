<?php

namespace RedJasmine\Admin;

use RedJasmine\Admin\Commands\AdminCommand;
use RedJasmine\Admin\Domain\Models\Admin;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class AdminPackageServiceProvider extends PackageServiceProvider
{

    public function packageBooted()
    {
        // app(PermissionRegistrar::class)
        //     ->setPermissionClass(Permission::class)
        //     ->setRoleClass(Role::class);
    }

    public function configurePackage(Package $package) : void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('red-jasmine-admin')
            ->hasConfigFile()
            ->hasTranslations()
            ->hasRoutes(['api'])
            //->hasViews()
            ->hasMigrations([
                '2025_01_01_000010_create_admin_table',
                '2025_01_01_000011_create_admin_groups_table'
            ])
            ->runsMigrations();
    }


    public function packageRegistered() : void
    {

        // 添加  user 配置

        $this->app->config->set('auth.providers.admins', [
            'driver' => 'eloquent',
            'model'  => Admin::class,
        ]);

        $this->app->config->set('auth.guards.admin', [
            'driver'   => 'jwt',
            'provider' => 'admins',
        ]);


    }
}
