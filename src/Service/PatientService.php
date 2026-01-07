<?php

namespace App\Service;

use App\Entity\Patient;
use App\Repository\PatientRepository;

class PatientService implements PatientServiceInterface
{
    public function __construct(private readonly PatientRepository $patientRepository) {}

    public function findByTelephone(string $telephone): ?Patient
    {
        return $this->patientRepository->findOneByTelephone($telephone);
    }
}
