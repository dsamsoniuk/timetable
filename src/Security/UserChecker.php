<?php

namespace App\Security;

use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class UserChecker implements UserCheckerInterface
{
    public function __construct(private TranslatorInterface $trans){}
    public function checkPreAuth(UserInterface $user): void
    {
        if ($user->isActive() === false) {
            throw new CustomUserMessageAuthenticationException($this->trans->trans("Your account is not active. Please contact with admin."));
        }
    }

    public function checkPostAuth(UserInterface $user, ?TokenInterface $token = null): void
    {

    }
}