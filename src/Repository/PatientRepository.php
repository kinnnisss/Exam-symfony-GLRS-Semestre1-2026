<?php

namespace App\Repository;

use App\Entity\Patient;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PatientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Patient::class);
    }

    public function findOneByTelephone(string $telephone): ?Patient
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.telephone = :tel')
            ->setParameter('tel', $telephone)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findOneByLogin(string $login): ?Patient
    {
        return $this->findOneBy(['login' => $login]);
    }
}
