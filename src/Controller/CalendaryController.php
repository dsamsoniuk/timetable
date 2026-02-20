<?php

namespace App\Controller;

use App\Repository\TermRepository;
use DateInterval;
use DateTime;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CalendaryController extends AbstractController
{
    public function __construct(
        private TermRepository $termRepository
    ){}

    #[Route('/calendary', name: 'app_calendary')]
    public function month(Request $request): Response
    {
        return $this->render('calendary/index.html.twig', [
            'calendar_type' => 'date',
            'calendar_date' => null,
        ]);
    }
    #[Route('/calendary/day', name: 'app_calendary_day')]
    public function day(Request $request): Response
    {
        $date = $request->query->get('date', '2026-02-17');
        
        return $this->render('calendary/index.html.twig', [
            'calendar_type' => 'datetime',
            'calendar_date' => $date,
        ]);
    }
    #[Route('/calendary/terms', name: 'app_calendary_terms')]
    public function getTerms(
        Request $request
    ): Response
    {
        $format = $request->query->get('format', 'date');
        $startDate = $request->query->get('startDate', '');

        $exprDate = $format === 'datetime' ? '%Y-%m-%dT%H:%i:%s' : '%Y-%m-%d';

        $start = new DateTime($startDate);
        $end = new DateTime($startDate);
        $end->add(new DateInterval('P30D'));

        $terms = $this->termRepository
            ->createQueryBuilder('t')
            ->select([
                't.id',
                "concat(t.title, ', ', i.username) as title", 
                "DATE_FORMAT(t.start_date, '".$exprDate."') as start", 
                "DATE_FORMAT(t.end_date, '".$exprDate."') as end"
            ])
            ->leftJoin('t.instructor', 'i')
            ->where('t.start_date >= :start')
            ->andWhere('t.end_date < :end')
            // ->andWhere('i.is_active = :isActive')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getArrayResult()
            ;

        return new JsonResponse($terms);
    }
}
