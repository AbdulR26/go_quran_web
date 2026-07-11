<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Listeners\LogAuthActivity;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Repositories\Contracts\UserRepositoryInterface::class,
            \App\Repositories\Eloquent\UserRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\GuideRepositoryInterface::class,
            \App\Repositories\Eloquent\GuideRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(\Illuminate\Auth\Events\Login::class, [LogAuthActivity::class, 'login']);
        Event::listen(\Illuminate\Auth\Events\Logout::class, [LogAuthActivity::class, 'logout']);
        Event::listen(\Illuminate\Auth\Events\Failed::class, [LogAuthActivity::class, 'failed']);
    }
}
