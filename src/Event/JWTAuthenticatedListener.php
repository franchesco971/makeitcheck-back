<?php

namespace App\Event;

use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTCreatedEvent;
use App\Entity\User;

class JWTAuthenticatedListener
{
    public function onJWTCreated(JWTCreatedEvent $event)
    {
        $payload = $event->getData();
        
        /**
         * @var User $user
         */
        $user = $event->getUser();
        $payload['id'] = $user->getId();

        $event->setData($payload);
    }
}
