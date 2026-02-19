<?php

namespace App\Controller;

use App\Repository\TermRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Query\Parameter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CalendaryController extends AbstractController
{
    public function __construct(
        private TermRepository $termRepository
    ){
    }
    #[Route('/calendary', name: 'app_calendary')]
    public function month(Request $request): Response
    {
        // $start = new \DateTime('first day of this month 00:00:00');
        // $end   = new \DateTime('first day of next month 00:00:00');

        // $terms = $this->termRepository
        //     ->createQueryBuilder('t')
        //     ->select(['t.id', 't.title', "DATE_FORMAT(t.start_date, '%Y-%m-%dT%H:%i:%s') as start", "DATE_FORMAT(t.end_date, '%Y-%m-%d') as end"])
        //     ->where('t.start_date >= :start')
        //     ->andWhere('t.end_date < :end')
        //     ->setParameter('start', $start)
        //     ->setParameter('end', $end)
        //     ->getQuery()
        //     ->getArrayResult()
        //     ;

        return $this->render('calendary/index.html.twig', [
            'calendar_type' => 'month',
            'calendar_date' => null,
        ]);
    }
    #[Route('/calendary/day', name: 'app_calendary_day')]
    public function day(Request $request): Response
    {
        $date = $request->query->get('date', '2026-02-17');
        
        return $this->render('calendary/index.html.twig', [
            'calendar_type' => 'day',
            'calendar_date' => $date,
        ]);
    }
    #[Route('/calendary/month', name: 'app_calendary_month')]
    public function getMonthData(
        Request $request
    ): Response
    {
        $format = $request->query->get('format', 'date');

        $exprDate = $format === 'datetime' ? '%Y-%m-%dT%H:%i:%s' : '%Y-%m-%d';

        $start = new \DateTime('first day of this month 00:00:00');
        $end   = new \DateTime('first day of next month 00:00:00');

        $terms = $this->termRepository
            ->createQueryBuilder('t')
            ->select([
                't.id',
                'i.username as title', 
                "DATE_FORMAT(t.start_date, '".$exprDate."') as start", 
                "DATE_FORMAT(t.end_date, '".$exprDate."') as end"
            ])
            ->leftJoin('t.instructor', 'i',)
            ->where('t.start_date >= :start')
            ->andWhere('t.end_date < :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getArrayResult()
            ;

        return new JsonResponse($terms);
        // return new JsonResponse([
        //     ['title' => 'Jacek Placek', 'start' => '2026-02-17T10:00:00']
        // ]);
    }
}
