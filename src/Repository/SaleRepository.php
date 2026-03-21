<?php

namespace App\Repository;

use App\Entity\Sale;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Sale>
 */
class SaleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Sale::class);
    }

    /**
     * @return Sale[] Returns the latest 5 sales
     */
    public function findRecentSales(): array
    {
        return $this->createQueryBuilder('s')
            ->orderBy('s.saleDate', 'DESC')
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();
    }
}
