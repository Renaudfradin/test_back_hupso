<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;

class ApiController extends AbstractController
{
    #[Route('/api', name: 'app_api')]
    #[OA\Get(
        path: '/api',
        summary: 'Point d\'entrée de l\'API',
        tags: ['API']
    )]
    #[OA\Response(
        response: 200,
        description: 'Message de bienvenue',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Welcome to API controller!')
            ]
        )
    )]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'Welcome to API controller!',
        ]);
    }

    #[Route('/users', name: 'list_user')]
    #[OA\Get(
        path: '/users',
        summary: 'Liste tous les utilisateurs',
        tags: ['Users']
    )]
    #[OA\Response(
        response: 200,
        description: 'Liste des utilisateurs',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(
                properties: [
                    new OA\Property(property: 'id', type: 'integer', example: 1),
                    new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                    new OA\Property(property: 'email', type: 'string', example: 'john@example.com')
                ]
            )
        )
    )]
    public function listUsers(EntityManagerInterface $entityManager, Request $request): JsonResponse
    {
        $repository = $entityManager->getRepository(User::class);
        $users = $repository->findAll();

        $usersArray = [];
        foreach ($users as $user) {
            $usersArray[] = [
                'id' => $user->getId(),
                'name' => $user->getName(),
                'email' => $user->getEmail()
            ];
        }

        return $this->json($usersArray);
    }


}
