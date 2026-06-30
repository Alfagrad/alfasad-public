<?php

namespace App\Observers;

use App\Actions\GenerateLoginToken;
use App\Models\User;

class UserObserver
{
    public function creating(User $user): void
    {
        if (!$user->login_token) {
            $user->login_token = app(GenerateLoginToken::class)(User::pluck('login_token')->all());
        }
    }

    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        //
    }

    public function updating(User $user): void
    {
        if (auth()->check()) {
            user()->can('update', $user);
        }
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
