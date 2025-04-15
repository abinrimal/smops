<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use App\Models\UserProfile;

class CreateUserProfile
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        
    }

    /**
     * Handle the event.
     */
    public function handle(UserRegistered $event): void
    {
        UserProfile::create([
            'user_id' => $event->user->id,
            'company_name' => null, // Default values or null
            'abn' => null,
            'phone' => null,
            'email' => $event->user->email, // Example of copying from the User model
            'logo' => null,
            'website' => null,
            'account_name' => null,
            'bsb' => null,
            'account_number' => null,
            'pay_id' => null,
        ]);
    }
}
