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
        $user->setUsername('Admin');
        $user->setRoles(['ROLE_ADMIN']);
        $user->setPassword($this->userPasswordHasher->hashPassword($user, 'admin12'));
        $manager->persist($user);

        $user = new User();
        $user->setEmail('worker@test.pl');
        $user->setIsVerified(true);
        $user->setUsername('Worker');
        $user->setRoles(['ROLE_WORKER']);
        $user->setPassword($this->userPasswordHasher->hashPassword($user, 'worker12'));
        $manager->persist($user);

        $manager->flush();
    }
}
