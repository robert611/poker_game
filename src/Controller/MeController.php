<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class MeController extends AbstractController
{
    #[OA\Tag(name: 'Authentication')]
    #[OA\Get(summary: 'Returns the logged-in user')]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'The logged-in user',
        content: new OA\JsonContent(
            required: ['id', 'username'],
            properties: [
                new OA\Property(property: 'id', type: 'integer', example: 1),
                new OA\Property(property: 'username', type: 'string', example: 'tom12563267'),
            ],
        ),
    )]
    #[OA\Response(response: Response::HTTP_UNAUTHORIZED, description: 'The user is not logged in')]
    #[Route('/api/me', name: 'api_me', methods: ['GET'], format: 'json')]
    #[IsGranted('ROLE_USER')]
    public function me(#[CurrentUser] User $user): JsonResponse
    {
        return $this->json(['id' => $user->getId(), 'username' => $user->getUsername()]);
    }
}
