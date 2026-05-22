<?php

namespace App\Security;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Encapsulates user-creation logic so controllers stay slim and respect SOLID (SRP + DIP).
 */
final class UserRegistrar
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly UserRepository $userRepository,
    ) {
    }

    public function register(User $user, string $plainPassword): User
    {
        if ($this->userRepository->findOneBy(['email' => $user->getEmail()]) !== null) {
            throw new \DomainException('An account with this email already exists.');
        }

        $user->setPassword($this->passwordHasher->hashPassword($user, $plainPassword));

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }
}
