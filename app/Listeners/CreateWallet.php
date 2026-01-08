<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;

class CreateWallet
{
    /**
     * Handle the event.
     */
    public function handle(Registered $event): void
    {
        $user = $event->user;

        // যদি wallet না থাকে
        if (!$user->wallet) {
            $user->wallet()->create();
        }
    }
}
