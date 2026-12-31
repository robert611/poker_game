<?php

declare(strict_types=1);

namespace App\Tests\Functional\Controller;

use App\Repository\UserRepository;
use App\Tests\Common\Fixtures;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class RegistrationControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private UserRepository $userRepository;
    private UserPasswordHasherInterface $passwordHasher;
    private Fixtures $fixtures;

    protected function setUp(): void
    {
        $this->client = self::createClient(server: ['HTTP_SEC_FETCH_SITE' => 'same-origin']);
        $this->userRepository = self::getContainer()->get(UserRepository::class);
        $this->passwordHasher = self::getContainer()->get(UserPasswordHasherInterface::class);
        $this->fixtures = self::getContainer()->get(Fixtures::class);
    }

    #[Test]
    public function it_registers_user(): void
    {
        // given
        $data = [
            'username' => 'Victor_1',
            'email' => 'victor@example.com',
            'password' => 'password1234',
        ];

        // when
        $this->client->jsonRequest('POST', '/api/register', $data);

        // then
        self::assertResponseStatusCodeSame(201);

        // and then
        $user = $this->userRepository->findOneBy(['username' => 'Victor_1']);
        self::assertNotNull($user);
        self::assertSame('victor@example.com', $user->getEmail());
        self::assertSame(['ROLE_USER'], $user->getRoles());

        // and then
        $response = json_decode($this->client->getResponse()->getContent(), true);
        self::assertSame(
            [
                'id' => $user->getId(),
                'username' => 'Victor_1',
            ],
            $response,
        );

        // and then (password is stored as a hash)
        self::assertNotSame('password1234', $user->getPassword());
        self::assertTrue($this->passwordHasher->isPasswordValid($user, 'password1234'));
    }

    #[Test]
    #[DataProvider('provideInvalidData')]
    public function it_rejects_invalid_data(
        string $username,
        string $email,
        string $password,
        string $expectedInvalidField,
    ): void {
        // given
        $data = [
            'username' => $username,
            'email' => $email,
            'password' => $password,
        ];

        // when
        $this->client->jsonRequest('POST', '/api/register', $data);

        // then
        self::assertResponseStatusCodeSame(422);

        // and then
        $response = json_decode($this->client->getResponse()->getContent(), true);
        self::assertSame([$expectedInvalidField], array_column($response['violations'], 'propertyPath'));

        // and then
        self::assertSame(0, $this->userRepository->count());
    }

    #[Test]
    public function it_rejects_taken_username_and_email_regardless_of_letter_case(): void
    {
        // given
        $this->fixtures->aCustomUser('Victor_1', 'victor@example.com', 'password1234');

        // and given
        $data = [
            'username' => 'VICTOR_1',
            'email' => 'Victor@Example.com',
            'password' => 'password1234',
        ];

        // when
        $this->client->jsonRequest('POST', '/api/register', $data);

        // then
        self::assertResponseStatusCodeSame(422);

        // and then
        $response = json_decode($this->client->getResponse()->getContent(), true);
        self::assertSame(['username', 'email'], array_column($response['violations'], 'propertyPath'));

        // and then
        self::assertSame(1, $this->userRepository->count());
    }

    /**
     * @param list<string> $expectedErrors
     */
    #[Test]
    #[DataProvider('provideLanguages')]
    public function it_returns_errors_in_requested_language(string $language, array $expectedErrors): void
    {
        // given
        $this->fixtures->aCustomUser('Victor_1', 'victor@example.com', 'password1234');

        // and given
        $data = [
            'username' => 'Victor_1',
            'email' => 'victor@example.com',
            'password' => '12345678901',
        ];

        // when
        $this->client->jsonRequest('POST', '/api/register', $data, ['HTTP_ACCEPT_LANGUAGE' => $language]);

        // then
        $response = json_decode($this->client->getResponse()->getContent(), true);
        self::assertSame($expectedErrors, array_column($response['violations'], 'title'));
    }

    /**
     * @return iterable<string, array{string, list<string>}>
     */
    public static function provideLanguages(): iterable
    {
        $polishErrors = [
            'Ta nazwa użytkownika jest już zajęta.',
            'Ten adres e-mail jest już używany.',
            'Ta wartość jest zbyt krótka. Powinna mieć 12 lub więcej znaków.',
        ];

        return [
            'polish' => ['pl', $polishErrors],
            'english' => [
                'en',
                [
                    'This username is already taken.',
                    'This email is already used.',
                    'This value is too short. It should have 12 characters or more.',
                ],
            ],
            'unsupported language falls back to polish' => ['de', $polishErrors],
        ];
    }

    /**
     * @return iterable<string, array{string, string, string, string}>
     */
    public static function provideInvalidData(): iterable
    {
        return [
            'too short username' => [
                'victor1',
                'victor@example.com',
                'password1234',
                'username',
            ],
            'username with forbidden characters' => [
                'victor_1!',
                'victor@example.com',
                'password1234',
                'username',
            ],
            'username with forbidden word' => [
                'Super_Admin1',
                'victor@example.com',
                'password1234',
                'username',
            ],
            'invalid email' => [
                'Victor_1',
                'victor',
                'password1234',
                'email',
            ],
            'too short password' => [
                'Victor_1',
                'victor@example.com',
                '12345678901',
                'password',
            ],
            'too long password' => [
                'Victor_1',
                'victor@example.com',
                str_repeat('a', 65),
                'password',
            ],
            'password containing username' => [
                'Victor_1',
                'victor@example.com',
                'my-VICTOR_1-password',
                'password',
            ],
            'password containing email' => [
                'Victor_1',
                'victor@example.com',
                'my-Victor@Example.com',
                'password',
            ],
        ];
    }
}
