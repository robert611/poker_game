<?php

declare(strict_types=1);

namespace App\Tests\Functional\Controller;

use App\Tests\Common\Fixtures;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class MeControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private Fixtures $fixtures;

    protected function setUp(): void
    {
        $this->client = self::createClient(server: ['HTTP_SEC_FETCH_SITE' => 'same-origin']);
        $this->fixtures = self::getContainer()->get(Fixtures::class);
    }

    #[Test]
    public function it_returns_logged_in_user(): void
    {
        // given
        $user = $this->fixtures->aCustomUser('Victor_1', 'victor@example.com', 'password1234');

        // and given (real login, so the test also checks that the session works in the next request)
        $this->client->jsonRequest('POST', '/api/login', [
            'username' => 'Victor_1',
            'password' => 'password1234',
        ]);

        // when
        $this->client->request('GET', '/api/me');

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
    }

    #[Test]
    public function it_rejects_not_logged_in_user(): void
    {
        // when
        $this->client->request('GET', '/api/me');

        // then
        self::assertResponseStatusCodeSame(401);
        self::assertResponseHeaderSame('Content-Type', 'application/problem+json');
    }
}
