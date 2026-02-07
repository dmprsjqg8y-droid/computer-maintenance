<?php

namespace App\Repository;

use App\Entity\Technician;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Technician>
 */
class TechnicianRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Technician::class);
    }

    public function findAvailableTechnicians(): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.isAvailable = :available')
            ->setParameter('available', true)
            ->orderBy('t.firstName', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
