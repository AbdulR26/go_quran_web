<?php

namespace App\Listeners;

use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Failed;

class LogAuthActivity
{
    /**
     * Handle user login event.
     */
    public function login(Login $event): void
    {
        $user = $event->user;
        ActivityLogger::log(
            'login',
            "User \"{$user->name}\" berhasil masuk.",
            $user
        );
    }

    /**
     * Handle user logout event.
     */
    public function logout(Logout $event): void
    {
        $user = $event->user;
        if ($user) {
            ActivityLogger::log(
                'logout',
                "User \"{$user->name}\" berhasil keluar.",
                $user
            );
        }
    }

    /**
     * Handle failed login event.
     */
    public function failed(Failed $event): void
    {
        $credentials = $event->credentials;
        $email = $credentials['email'] ?? 'Unknown';

        ActivityLogger::log(
            'login_failed',
            "Gagal masuk dengan email: \"{$email}\"",
            null,
            ['credentials' => ['email' => $email]]
        );
    }
}
