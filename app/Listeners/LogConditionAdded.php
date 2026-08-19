<?php

namespace App\Listeners;

use App\Events\ConditionAdded;

class LogConditionAdded
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ConditionAdded $event): void
    {
        logger()->info("Condition added: {$event->condition->name} (patient #{$event->condition->patient_id})");
    }
}
