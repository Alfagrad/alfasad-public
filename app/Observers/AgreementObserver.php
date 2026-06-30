<?php

namespace App\Observers;

use App\Models\Agreement;

class AgreementObserver
{
    /**
     * Handle the Agreement "created" event.
     */
    public function created(Agreement $agreement): void
    {
        //
    }

    /**
     * Handle the Agreement "updated" event.
     */
    public function updated(Agreement $agreement): void
    {
        //
    }

    /**
     * Handle the Agreement "deleted" event.
     */
    public function deleted(Agreement $agreement): void
    {
        //
    }

    /**
     * Handle the Agreement "restored" event.
     */
    public function restored(Agreement $agreement): void
    {
        //
    }

    public function retrieved(Agreement $agreement): void
    {
        //
    }

    /**
     * Handle the Agreement "force deleted" event.
     */
    public function forceDeleted(Agreement $agreement): void
    {
        //
    }
}
