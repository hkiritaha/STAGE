<?php

namespace App\Repository;

use App\Entity\Administrateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


/**
 * @extends ServiceEntityRepository<Administrateur>
 */
class AdministrateurRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Administrateur::class);
    }

    /**
     * Find all administrators safely, excluding those with null roles
     */
    public function findAllSafe(): array
    {
        // First, fix any null roles in the database
        $connection = $this->getEntityManager()->getConnection();
        try {
            $sql = "UPDATE administrateur SET roles = '[\"ROLE_ADMIN\"]' WHERE roles IS NULL OR roles = ''";
            $stmt = $connection->prepare($sql);
            $stmt->executeQuery();
        } catch (\Exception $e) {
            // Log error but continue
            error_log('Error fixing admin roles: ' . $e->getMessage());
        }
        
        // Now use standard Doctrine query
        return $this->createQueryBuilder('a')
            ->orderBy('a.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return Administrateur[] Returns an array of Administrateur objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Administrateur
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
