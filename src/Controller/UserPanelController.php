<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\EmailForm;
use App\Form\PasswordFormType;
use App\Form\UserType;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class UserPanelController extends AbstractController
{
    #[Route('/user/panel', name: 'app_user_panel')]
    public function index(
        Request $request, 
        EntityManagerInterface $em,
        UserPasswordHasherInterface $userPasswordHasher
        ): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        /**
         * User data form
         */
        $userForm = $this->createForm(UserType::class, $user);
        $userForm->handleRequest($request);
        if ($userForm->isSubmitted() && $userForm->isValid()) {
            $user->setEmail($userForm->get('email')->getData());
            $user->setUsername($userForm->get('username')->getData());
            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Data has been changed');
            return $this->redirectToRoute('app_user_panel');
        }

        /**
         * Password form
         */
        $passwordForm = $this->createForm(PasswordFormType::class);
        $passwordForm->handleRequest($request);
        if ($passwordForm->isSubmitted() && $passwordForm->isValid()) {

            $plainPassword = $passwordForm->get('password')->getData();
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));
            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Password has been changed');
            return $this->redirectToRoute('app_user_panel');
        }

        return $this->render('user_panel/index.html.twig', [
            'userForm' => $userForm,
            'passwordForm' => $passwordForm,
        ]);
    }
}
