<?php

namespace BijaySah\NepalAdmin;


use illuminate\Support\ServiceProvider;

class NepalAdminServiceProvider extends ServiceProvider {

    public function register(): void{
        $this->mergeConfigFrom(
            __DIR__ . '/../config/nepal-admin.php', 'nepal-admin'
        );

        $this->app->singleton('nepal-admin', function($app){
            return new Services\NepalAdminService();
        });
    }

    public function boot():void{
        $this->publishes([
            __DIR__ . '/../config/nepal-admin.php'
                => config_path('nepal-admin.php'),
        ], 'nepal-admin-config');

        $this->publishes([
            __DIR__ . '/../resources/data'
                => storage_path('app/nepal-admin'),
        ], 'nepal-admin-data');

        $this->loadMigrationsFrom(
            __DIR__ . '/../database/migrations'
        );

        $this->loadRoutesFrom(
            __DIR__ . '/../routes/api.php'
        );
    }

}