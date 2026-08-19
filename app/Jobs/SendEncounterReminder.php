<?php

namespace App\Jobs;

use App\Mail\EncounterReminderMail;
use App\Models\Encounter;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendEncounterReminder implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Encounter $encounter,
    ) {}

    public function handle(): void
    {
        $doctor = $this->encounter->doctor;

        if (! $doctor?->email) {
            return;
        }

        Mail::to($doctor->email)->send(new EncounterReminderMail($this->encounter));
    }
}
