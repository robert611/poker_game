<?php

declare(strict_types=1);

namespace App\Tests\Functional\Controller;

use App\Tests\Common\Fixtures;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Psr\Cache\CacheItemPoolInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LoginControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private Fixtures $fixtures;
    private CacheItemPoolInterface $rateLimiterCache;

    protected function setUp(): void
    {
        $this->client = self::createClient(server: ['HTTP_SEC_FETCH_SITE' => 'same-origin']);
        $this->fixtures = self::getContainer()->get(Fixtures::class);
        $this->rateLimiterCache = self::getContainer()->get('cache.rate_limiter');
    }

    protected function tearDown(): void
    {
        // failed logins are counted in the cache, which DAMA does not roll back
        $this->rateLimiterCache->clear();

        parent::tearDown();
    }

    #[Test]
    public function it_logs_user_in(): void
    {
        // given
        $user = $this->fixtures->aCustomUser('Victor_1', 'victor@example.com', 'password1234');

        // and given
        $data = [
            'username' => 'Victor_1',
            'password' => 'password1234',
        ];

        // when
        $this->client->jsonRequest('POST', '/api/login', $data);

        // then
        self::assertResponseStatusCodeSame(200);

        // and then
        $response = json_decode($this->client->getResponse()->getContent(), true);
        self::assertSame(
            [
                'id' => $user->getId(),
                'username' => 'Victor_1',
            ],
            $response,
        );

        // and then (session cookie is set, MOCKSESSID is its name in tests)
        self::assertBrowserHasCookie('MOCKSESSID');
    }

    #[Test]
    #[DataProvider('provideIncorrectCredentials')]
    public function it_rejects_incorrect_credentials(string $username, string $password): void
    {
        // given
        $this->fixtures->aCustomUser('Victor_1', 'victor@example.com', 'password1234');

        // and given
        $data = [
            'username' => $username,
            'password' => $password,
        ];

        // when
        $this->client->jsonRequest('POST', '/api/login', $data);

        // then
        self::assertResponseStatusCodeSame(401);

        // and then (the same message in every case, so it does not reveal whether the account exists)
        $response = json_decode($this->client->getResponse()->getContent(), true);
        self::assertSame(['error' => 'Incorrect username or password. Usernames are case-sensitive.'], $response);

        // and then
        self::assertBrowserNotHasCookie('MOCKSESSID');
    }

    /**
     * @param array<string, string> $data
     */
    #[Test]
    #[DataProvider('provideIncompleteData')]
    public function it_rejects_incomplete_data(array $data): void
    {
        // when
        $this->client->jsonRequest('POST', '/api/login', $data);

        // then
        self::assertResponseStatusCodeSame(400);
    }

    #[Test]
    public function it_returns_error_in_polish(): void
    {
        // given
        $data = [
            'username' => 'Victor_1',
            'password' => 'password1234',
        ];

        // when
        $this->client->jsonRequest('POST', '/api/login', $data, ['HTTP_ACCEPT_LANGUAGE' => 'pl']);

        // then
        $response = json_decode($this->client->getResponse()->getContent(), true);
        self::assertSame(
            ['error' => 'Nieprawidłowa nazwa użytkownika lub hasło. Wielkość liter ma znaczenie.'],
            $response,
        );
    }

    #[Test]
    public function it_blocks_login_after_too_many_failed_attempts(): void
    {
        // given
        $this->fixtures->aCustomUser('Victor_1', 'victor@example.com', 'password1234');

        // and given
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->client->jsonRequest('POST', '/api/login', [
                'username' => 'Victor_1',
                'password' => 'password12345',
            ]);
        }

        // when (even the correct password is rejected now)
        $this->client->jsonRequest('POST', '/api/login', [
            'username' => 'Victor_1',
            'password' => 'password1234',
        ]);

        // then
        self::assertResponseStatusCodeSame(401);

        // and then
        $response = json_decode($this->client->getResponse()->getContent(), true);
        self::assertSame(
            ['error' => 'Too many failed login attempts, please try again in 1 minute.'],
            $response,
        );
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function provideIncorrectCredentials(): iterable
    {
        return [
            'wrong password' => ['Victor_1', 'password12345'],
            'unknown username' => ['Victor_2', 'password1234'],
            'different letter case' => ['victor_1', 'password1234'],
            'text after NUL character' => ["Victor_1\0a", 'password1234'],
        ];
    }

    /**
     * @return iterable<string, array{array<string, string>}>
     */
    public static function provideIncompleteData(): iterable
    {
        return [
            'missing username' => [['password' => 'password1234']],
            'missing password' => [['username' => 'Victor_1']],
        ];
    }
}
