<?php

namespace App\Service;

use App\Entity\Patient;

interface PatientServiceInterface
{
    public function findByTelephone(string $telephone): ?Patient;
}
