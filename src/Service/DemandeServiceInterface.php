<?php

namespace App\Service;

use App\Entity\Demande;

interface DemandeServiceInterface
{
    public function createDemandeFromForm(Demande $demande, string $telephone): Demande;

    /** @return Demande[] */
    public function listDemandesEnAttente(): array;

    public function validerDemande(Demande $demande): Demande;

    public function refuserDemande(Demande $demande): Demande;
}
