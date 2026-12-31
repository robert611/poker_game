<?php

declare(strict_types=1);

namespace App\Tests\Functional\Controller;

use App\Tests\Common\Fixtures;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LogoutControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private Fixtures $fixtures;

    protected function setUp(): void
    {
        $this->client = self::createClient(server: ['HTTP_SEC_FETCH_SITE' => 'same-origin']);
        $this->fixtures = self::getContainer()->get(Fixtures::class);
    }

    #[Test]
    public function it_logs_user_out(): void
    {
        // given
        $this->fixtures->aCustomUser('Victor_1', 'victor@example.com', 'password1234');

        // and given
        $this->client->jsonRequest('POST', '/api/login', [
            'username' => 'Victor_1',
            'password' => 'password1234',
        ]);
        self::assertBrowserHasCookie('MOCKSESSID');

        // when
        $this->client->request('POST', '/api/logout');

        // then
        self::assertResponseStatusCodeSame(204);
        self::assertBrowserNotHasCookie('MOCKSESSID');

        // and then
        $this->client->request('GET', '/api/me');
        self::assertResponseStatusCodeSame(401);
    }

    #[Test]
    public function it_does_not_log_user_out_with_get_request(): void
    {
        // given
        $user = $this->fixtures->aCustomUser('Victor_1', 'victor@example.com', 'password1234');
        $this->client->loginUser($user);

        // when
        $this->client->request('GET', '/api/logout');

        // then
        self::assertResponseStatusCodeSame(405);

        // and then
        $this->client->request('GET', '/api/me');
        self::assertResponseStatusCodeSame(200);
    }
}
