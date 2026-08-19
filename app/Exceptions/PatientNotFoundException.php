<?php

namespace App\Exceptions;

use Exception;

class PatientNotFoundException extends Exception
{
    protected int $patientId;

    public function __construct(int $patientId)
    {
        $this->patientId = $patientId;

        parent::__construct("Patient {$patientId} not found.");
    }

    public function report(): void
    {
        logger()->info($this->getMessage());
    }

    public function render()
    {
        return response()->json([
            'message' => $this->getMessage(),
            'patient_id' => $this->patientId,
        ], 404);
    }
}
