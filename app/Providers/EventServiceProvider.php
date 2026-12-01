<?php

namespace App\Providers;

use App\Events\User\UserAuthenticated;
use App\Events\User\UserRegistered;
use App\Listeners\User\CreateUserQrCode;
use App\Listeners\User\HandleUserAuthenticated;
use App\Listeners\User\SendVerificationOtpMail;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    // The event listener mappings for the application.
    protected $listen = [
        UserRegistered::class => [
            SendVerificationOtpMail::class.'@handle',
            CreateUserQrCode::class.'@handle',
        ],
        UserAuthenticated::class => [
            HandleUserAuthenticated::class.'@handle',
        ],
    ];

    /**
     * Summary of shouldDiscoverEvents
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }

    /**
     * Summary of discoverEventsWithin
     */
    protected function discoverEventsWithin(): array
    {
        return [];
    }
}
