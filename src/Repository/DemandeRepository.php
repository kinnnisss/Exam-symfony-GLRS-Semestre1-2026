<?php

namespace App\Repository;

use App\Entity\Demande;
use App\Enum\EtatRV;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class DemandeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Demande::class);
    }

    /**
     * @return Demande[]
     */
    public function findByEtat(string $etat): array
    {
        return $this->createQueryBuilder('d')
            ->andWhere('d.etat = :etat')
            ->setParameter('etat', $etat)
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Demande[]
     */
    public function findEnAttente(): array
    {
        return $this->findByEtat(EtatRV::EN_ATTENTE->value);
    }
}
