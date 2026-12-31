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

class LoginController extends AbstractController
{
    /**
     * The password is checked by json_login (security.yaml) before this method runs
     */
    #[OA\Tag(name: 'Authentication')]
    #[OA\Post(summary: 'Logs the user in and starts a session')]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['username', 'password'],
            properties: [
                new OA\Property(property: 'username', type: 'string', example: 'tom12563267'),
                new OA\Property(property: 'password', type: 'string', example: 'password1234'),
            ],
        ),
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'The user is logged in, the session cookie is set',
        content: new OA\JsonContent(
            required: ['id', 'username'],
            properties: [
                new OA\Property(property: 'id', type: 'integer', example: 1),
                new OA\Property(property: 'username', type: 'string', example: 'tom12563267'),
            ],
        ),
    )]
    #[OA\Response(response: Response::HTTP_BAD_REQUEST, description: 'The username or password field is missing')]
    #[OA\Response(
        response: Response::HTTP_UNAUTHORIZED,
        description: 'The username or password is incorrect, or there were too many failed attempts',
        content: new OA\JsonContent(
            required: ['error'],
            properties: [
                new OA\Property(
                    property: 'error',
                    type: 'string',
                    example: 'Incorrect username or password. Usernames are case-sensitive.',
                ),
            ],
        ),
    )]
    #[Route('/api/login', name: 'api_login', methods: ['POST'], format: 'json')]
    public function login(#[CurrentUser] User $user): JsonResponse
    {
        return $this->json(['id' => $user->getId(), 'username' => $user->getUsername()]);
    }
}
