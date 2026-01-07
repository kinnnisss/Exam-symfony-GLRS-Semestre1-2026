<?php

namespace App\Service;

use App\Entity\Demande;
use App\Enum\EtatRV;
use App\Repository\DemandeRepository;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;

class DemandeService implements DemandeServiceInterface
{
    public function __construct(
        private readonly PatientServiceInterface $patientService,
        private readonly DemandeRepository $demandeRepository,
        private readonly EntityManagerInterface $em
    ) {}

    public function createDemandeFromForm(Demande $demande, string $telephone): Demande
    {
        $patient = $this->patientService->findByTelephone($telephone);

        if (!$patient) {
            throw new RuntimeException("Aucun patient trouvé avec ce téléphone.");
        }

        $demande->setPatient($patient);
        $demande->setEtat(EtatRV::EN_ATTENTE->value);
        $demande->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($demande);
        $this->em->flush();

        return $demande;
    }

    public function listDemandesEnAttente(): array
    {
        return $this->demandeRepository->findEnAttente();
    }

    public function validerDemande(Demande $demande): Demande
    {
        $demande->setEtat(EtatRV::VALIDEE->value);
        $this->em->flush();
        return $demande;
    }

    public function refuserDemande(Demande $demande): Demande
    {
        $demande->setEtat(EtatRV::ANNULEE->value);
        $this->em->flush();
        return $demande;
    }
}
