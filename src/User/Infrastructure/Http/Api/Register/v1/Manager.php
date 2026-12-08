<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Http\Api\Register\v1;

use App\User\Domain\Entity\User;
use App\User\Domain\Exception\UserAlreadyExistsException;
use App\User\Domain\Repository\UserRepositoryInterface;
use App\User\Infrastructure\Http\Api\Register\v1\In\Request;
use Lexik\Bundle\JWTAuthenticationBundle\Security\Http\Authentication\AuthenticationSuccessHandler;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final readonly class Manager
{
    public function __construct(
        private UserPasswordHasherInterface $hasher,
        private UserRepositoryInterface $userRepository,
        private AuthenticationSuccessHandler $successHandler,
    )
    {
    }

    public function register(Request $request): Response
    {
        if ($this->userRepository->existsByEmail($request->email)) {
            throw new UserAlreadyExistsException();
        }

        $user = new User()
            ->setname($request->name)
            ->setEmail($request->email);

        $user->setPassword($this->hasher->hashPassword($user, $request->password));

        $this->userRepository->create($user);

        return $this->successHandler->handleAuthenticationSuccess($user);
    }
}
