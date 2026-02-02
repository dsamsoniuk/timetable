<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\EmailForm;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserPanelController extends AbstractController
{
    #[Route('/user/panel', name: 'app_user_panel')]
    public function index(Request $request, EntityManagerInterface $em): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        $emailForm = $this->createForm(EmailForm::class, $user);
        $emailForm->handleRequest($request);
        if ($emailForm->isSubmitted() && $emailForm->isValid()) {
            $user->setEmail($emailForm->get('email')->getData());
            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Email changed');
            return $this->redirectToRoute('app_user_panel');
        }


        return $this->render('user_panel/index.html.twig', [
            'emailForm' => $emailForm,
        ]);
    }
}
