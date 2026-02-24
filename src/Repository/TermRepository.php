<?php

namespace App\Repository;

use App\Entity\Term;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Term>
 */
class TermRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Term::class);
    }

   public function getByMonth($start, $end, $exprDate): array
   {
       return $this->createQueryBuilder('t')
            ->select([
                't.id',
                "concat(i.username, '<br>', s.username) as title", 
                "DATE_FORMAT(t.start_date, '".$exprDate."') as start", 
                "DATE_FORMAT(t.end_date, '".$exprDate."') as end"
            ])
            ->leftJoin('t.instructor', 'i')
            ->leftJoin('t.student', 's')
            ->where('t.start_date >= :start')
            ->andWhere('t.end_date < :end')
            // ->andWhere('i.is_active = :isActive')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getArrayResult();
       ;
   }
   public function getByDay($start, $end, $exprDate): array
   {
       return $this->createQueryBuilder('t')
            ->select([
                't.id',
                "concat(i.username, '<br>', s.username,'<br> tel.', stu_addr.phone, '<br>', 
                DATE_FORMAT(t.start_date, '%H:%i'), ' -> ', DATE_FORMAT(t.end_date, '%H:%i'),
                '<br>') as title", 
                "DATE_FORMAT(t.start_date, '".$exprDate."') as start", 
                "DATE_FORMAT(t.end_date, '".$exprDate."') as end"
            ])
            ->leftJoin('t.instructor', 'i')
            ->leftJoin('t.student', 's')
            ->leftJoin('s.addresses', 'stu_addr')
            ->where('t.start_date >= :start')
            ->andWhere('t.end_date < :end')
            // ->andWhere('i.is_active = :isActive')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getArrayResult();
       ;
   }

//    public function findOneBySomeField($value): ?Term
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
