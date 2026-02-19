<?php

namespace App\Controller\Admin;

use App\Entity\Term;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class TermCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Term::class;
    }

    
    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('title'),
            DateTimeField::new('start_date', 'Data rozpoczęcia')
                ->setFormat('yyyy-MM-dd HH:mm')
                ->setRequired(true),
            DateTimeField::new('end_date', 'Data zakonczenia')
                ->setFormat('yyyy-MM-dd HH:mm')
                ->setRequired(true),
            AssociationField::new('instructor')
                ->autocomplete(),
            AssociationField::new('student')
                ->autocomplete()
        ];
    }
    
}
