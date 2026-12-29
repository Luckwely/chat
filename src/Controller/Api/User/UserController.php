<?php

namespace App\Controller\Api\User;

use App\Services\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/user')]
final class UserController extends AbstractController
{
    #[Route('', name: 'user.index', methods:['GET'])]
    public function __invoke(
        UserService $service
    ): Response
    {
        $users = $service->findUser();
        return $this->json([
            "message" => "User lists",
            "users" => $users
        ]);
    }
}
