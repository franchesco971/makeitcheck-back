<?php

namespace App\Event;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsDoctrineListener(event: Events::prePersist, priority: 500, connection: 'default')]
#[AsDoctrineListener(event: Events::preUpdate, priority: 500, connection: 'default')]
class UserPasswordHasherSubscriber
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function prePersist(PrePersistEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof User) {
            return;
        }

        $this->hashPassword($entity);
    }

    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof User) {
            return;
        }

        // Ne hasher que si le mot de passe a changé
        if ($args->hasChangedField('password')) {
            $this->hashPassword($entity);
        }
    }

    private function hashPassword(User $user): void
    {
        $plainPassword = $user->getPassword();

        // Ne hasher que si le mot de passe n'est pas déjà hashé
        // Les mots de passe hashés avec Argon2 commencent par $argon2
        // Les mots de passe hashés avec bcrypt commencent par $2y$
        if ($plainPassword && !str_starts_with($plainPassword, '$argon2') && !str_starts_with($plainPassword, '$2y$')) {
            $hashedPassword = $this->passwordHasher->hashPassword(
                $user,
                $plainPassword
            );
            $user->setPassword($hashedPassword);
        }
    }
}
