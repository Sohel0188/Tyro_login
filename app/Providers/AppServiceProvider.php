<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Failed;
use App\Listeners\SendSlackLoginNotification;
use App\Listeners\SendSlackFailedLoginNotification;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register login event listeners for Slack notifications
        Event::listen(Login::class, SendSlackLoginNotification::class);
        Event::listen(Failed::class, SendSlackFailedLoginNotification::class);
    }
}
