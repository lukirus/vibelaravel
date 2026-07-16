<?php

namespace App\Providers;

use App\Services\AuditLogger;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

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
        // Audit log: successful login
        Event::listen(Login::class, function (Login $event) {
            AuditLogger::log('login');
            $event->user->update(['last_login_at' => now()]);
        });

        // Audit log: failed login
        Event::listen(Failed::class, function (Failed $event) {
            $email = $event->credentials['email'] ?? 'unknown';
            AuditLogger::log('failed_login', null, null, [
                'email' => $email,
            ]);
        });

        // Audit log: logout
        Event::listen(Logout::class, function (Logout $event) {
            AuditLogger::log('logout');
        });
    }
}
