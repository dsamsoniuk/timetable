<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CalendaryController extends AbstractController
{
    #[Route('/calendary', name: 'app_calendary')]
    public function month(Request $request): Response
    {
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
    public function getMonthData(): Response
    {
        return new JsonResponse([
            ['title' => 'Jacek Placek', 'start' => '2026-02-17T10:00:00']
        ]);
    }
}
