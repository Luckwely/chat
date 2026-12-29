<?php

namespace App\Services;

use App\Repository\UserRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class UserService
{
    public function __construct(
        private UserRepository $userRepository
    )
    {}

    public function findUser(): array
    {
        $users = $this->userRepository->findUser();
        $data = [];
        if (!$users) {
            throw new NotFoundHttpException("User not found");
        }

        foreach ($users as $user) {
            $data[] = [
                'id' => $user->getId(),
                'username' => $user->getUsername(),
                'email' => $user->getEmail(),
                'role' => $user->getRoles(),
                'createdAt' => $user->getCreatedAt()->format("Y-m-d h:i:s")
            ];
        }
        return $data;
    }
}
