<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        $this->app->extend('session.database', function ($handler, $app) {
            return new \App\Session\DatabaseSessionHandler(
                $app['db']->connection(),
                $app['config']['session.table'],
                $app['config']['session.lifetime'],
                $app
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
