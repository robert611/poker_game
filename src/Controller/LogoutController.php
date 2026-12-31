<?php

declare(strict_types=1);

namespace App\Controller;

use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LogoutController extends AbstractController
{
    /**
     * The session is removed by logout (security.yaml) before this method runs
     */
    #[OA\Tag(name: 'Authentication')]
    #[OA\Post(summary: 'Logs the user out and removes the session')]
    #[OA\Response(response: Response::HTTP_NO_CONTENT, description: 'The user is logged out')]
    #[Route('/api/logout', name: 'api_logout', methods: ['POST'], format: 'json')]
    public function logout(): Response
    {
        return new Response(status: Response::HTTP_NO_CONTENT);
    }
}
