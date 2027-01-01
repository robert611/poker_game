<?php

declare(strict_types=1);

namespace App\Controller;

use App\DTO\RegisterUserRequest;
use App\Entity\User;
use DateTimeImmutable;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class RegistrationController extends AbstractController
{
    #[OA\Tag(name: 'Authentication')]
    #[OA\Post(summary: 'Creates a new user account')]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'The account has been created',
        content: new OA\JsonContent(
            required: ['id', 'username'],
            properties: [
                new OA\Property(property: 'id', type: 'integer', example: 1),
                new OA\Property(property: 'username', type: 'string', example: 'tom12563267'),
            ],
        ),
    )]
    #[OA\Response(response: Response::HTTP_UNPROCESSABLE_ENTITY, description: 'The submitted data is invalid')]
    #[Route('/api/register', name: 'api_register', methods: ['POST'], format: 'json')]
    public function register(
        #[MapRequestPayload(acceptFormat: 'json')] RegisterUserRequest $registerUserRequest,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator,
    ): JsonResponse {
        $user = new User();
        $user->setUsername($registerUserRequest->username);
        $user->setEmail($registerUserRequest->email);
        $user->setPassword($passwordHasher->hashPassword($user, $registerUserRequest->password));
        $user->setCreatedAt(new DateTimeImmutable());
        $user->setUpdatedAt(new DateTimeImmutable());

        $entityManager->persist($user);

        try {
            $entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            // another request took the username or email after the first validation
            $violations = $validator->validate($registerUserRequest);

            throw new UnprocessableEntityHttpException(
                previous: new ValidationFailedException($registerUserRequest, $violations),
            );
        }

        return $this->json(
            ['id' => $user->getId(), 'username' => $user->getUsername()],
            Response::HTTP_CREATED,
        );
    }
}
