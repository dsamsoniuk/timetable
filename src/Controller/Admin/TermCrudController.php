<?php

namespace App\Controller\Admin;

use App\Entity\Term;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class TermCrudController extends AbstractCrudController
{
    public function __construct(private EntityManagerInterface $em){}
    public static function getEntityFqcn(): string
    {
        return Term::class;
    }

    
    public function configureFields(string $pageName): iterable
    {

        $userRepo = $this->em->getRepository(User::class);

        return [
            TextField::new('title'),
            DateTimeField::new('start_date', 'Data rozpoczęcia')
                ->setFormat('yyyy-MM-dd HH:mm')
                ->renderAsChoice()
                ->setRequired(true),
            DateTimeField::new('end_date', 'Data zakonczenia')
                ->setFormat('yyyy-MM-dd HH:mm')
                ->renderAsChoice()
                ->setRequired(true),
            // AssociationField::new('instructor')
            //     ->autocomplete(),
            AssociationField::new('instructor')
                ->setFormTypeOption('query_builder', $userRepo->createInstructorsQueryBuilder()),
            AssociationField::new('student')
                ->setFormTypeOption('query_builder', $userRepo->createStudentQueryBuilder()),
            // AssociationField::new('student')
            //     ->autocomplete(),

        ];
 
    }
    
}
