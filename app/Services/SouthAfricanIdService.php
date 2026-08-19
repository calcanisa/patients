<?php

namespace App\Services;

class SouthAfricanIdService
{
    public function parse(string $nationalId): array
    {
        $datePart = substr($nationalId, 0, 6);

        $year = substr($datePart, 0, 2);
        $month = substr($datePart, 2, 2);
        $day = substr($datePart, 4, 2);

        $currentTwoDigitYear = (int) date('y');
        $year = (int) $year;

        if ($year > $currentTwoDigitYear) {
            $century = 1900;
        } else {
            $century = 2000;
        }

        $fullYear = $century + $year;

        $dateOfBirth = \Carbon\Carbon::createFromDate($fullYear, (int) $month, (int) $day);

        $genderDigits = (int) substr($nationalId, 6, 4);

        $gender = $genderDigits < 5000 ? 'female' : 'male';

        return [
            'date_of_birth' => $dateOfBirth,
            'gender' => $gender,
        ];
    }
}
