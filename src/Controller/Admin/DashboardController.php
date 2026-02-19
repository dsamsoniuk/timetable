<?php

namespace App\Controller\Admin;

use App\Entity\Address;
use App\Entity\ContactMessage;
use App\Entity\Term;
use App\Entity\User;
use App\Repository\ContactMessageRepository;
use App\Repository\UserRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(private UserRepository $userRepo, private ContactMessageRepository $contactRepo){
    }
    public function index(): Response
    {
        $numberOfUsers = $this->userRepo->createQueryBuilder('u')->select('COUNT(u.id)')->getQuery()->getSingleScalarResult();
        $numberOfMsg = $this->contactRepo->createQueryBuilder('m')->select('COUNT(m.id)')->getQuery()->getSingleScalarResult();

        return $this->render('admin/dashboard/dashboard.html.twig', [
            'numberOfUsers' => $numberOfUsers,
            'numberOfMsg' => $numberOfMsg,
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Admin dashboard');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToRoute('back to page', 'fa fa-arrow-left', 'app_main');
        yield MenuItem::section(label: 'Main');
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');

        yield MenuItem::section(label: 'Użytkownicy');
        yield MenuItem::linkToCrud('Wszyscy', 'fas fa-users', User::class);
        yield MenuItem::linkToCrud('Instruktorzy', 'fa fa-users', User::class)
            ->setController(InstructorCrudController::class);
        yield MenuItem::linkToCrud('Student', 'fa fa-users', User::class)
            ->setController(StudentCrudController::class);
        yield MenuItem::linkToCrud('Adresy studentow', 'fas fa-users', Address::class);

        yield MenuItem::section(label: 'Kalendarz');
        yield MenuItem::linkToCrud('Terminy', 'fas fa-comments', Term::class);

        yield MenuItem::section(label: 'Misc');
        yield MenuItem::linkToCrud('Wiadomości', 'fas fa-comments', ContactMessage::class);
        // yield MenuItem::subMenu('Models', 'fa fa-circle')
        //     ->setSubItems([
        //         MenuItem::linkToCrud('User', 'fas fa-comments', User::class)
        //     ]);
    }
}
