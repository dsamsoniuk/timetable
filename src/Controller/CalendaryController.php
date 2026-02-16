<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CalendaryController extends AbstractController
{
    #[Route('/calendary', name: 'app_calendary')]
    public function index(): Response
    {
        return $this->render('calendary/index.html.twig', [
            'controller_name' => 'CalendaryController',
        ]);
    }
}
