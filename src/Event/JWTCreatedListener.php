<?php

namespace App\Event;

use App\Repository\UserRepository;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTCreatedEvent;
use Symfony\Component\HttpFoundation\RequestStack;

class JWTCreatedListener
{
    public function __construct(
        private RequestStack $requestStack,
        private UserRepository $userRepository
    )
    {
    }

    public function onJWTCreated(JWTCreatedEvent $event):void
    {
        $payload       = $event->getData();

        $user = $this->userRepository->findOneByEmail($payload['email']);
        $payload['id'] = $user->getId();
        $payload['username'] = $user->getUserName();

        $event->setData($payload);
    }

}
