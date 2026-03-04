<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UsersFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $userPasswordHasher,){}
    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setEmail('admin@test.pl');
        $user->setIsVerified(true);
        $user->setIsActive(true);
        $user->setUsername('Admin');
        $user->setRoles(['ROLE_ADMIN']);
        $user->setPassword($this->userPasswordHasher->hashPassword($user, 'admin'));
        $manager->persist($user);

        $user = new User();
        $user->setEmail('pracownik@test.pl');
        $user->setIsVerified(true);
        $user->setIsActive(true);
        $user->setUsername('Instruktor Joe');
        $user->setRoles(['ROLE_WORKER']);
        $user->setPassword($this->userPasswordHasher->hashPassword($user, 'pracownik'));
        $manager->persist($user);

        $user = new User();
        $user->setEmail('student@test.pl');
        $user->setIsVerified(true);
        $user->setIsActive(true);
        $user->setUsername('Student Jacek');
        $user->setRoles(['ROLE_CUSTOMER']);
        $user->setPassword($this->userPasswordHasher->hashPassword($user, 'student'));
        $manager->persist($user);

        $manager->flush();
    }
}
