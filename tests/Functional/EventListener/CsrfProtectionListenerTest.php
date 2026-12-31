<?php

declare(strict_types=1);

namespace App\Tests\Functional\EventListener;

use App\Tests\Common\Fixtures;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CsrfProtectionListenerTest extends WebTestCase
{
    private KernelBrowser $client;
    private Fixtures $fixtures;

    protected function setUp(): void
    {
        $this->client = self::createClient();
        $this->fixtures = self::getContainer()->get(Fixtures::class);
    }

    /**
     * @param array<string, string> $headers
     */
    #[Test]
    #[DataProvider('provideForeignRequestHeaders')]
    public function it_rejects_login_from_another_site(array $headers): void
    {
        // given
        $this->fixtures->aCustomUser('Victor_1', 'victor@example.com', 'password1234');

        // and given
        $data = [
            'username' => 'Victor_1',
            'password' => 'password1234',
        ];

        // when
        $this->client->jsonRequest('POST', '/api/login', $data, $headers);

        // then
        self::assertResponseStatusCodeSame(403);

        // and then
        self::assertBrowserNotHasCookie('MOCKSESSID');
    }

    #[Test]
    public function it_does_not_log_user_out_from_another_site(): void
    {
        // given
        $user = $this->fixtures->aCustomUser('Victor_1', 'victor@example.com', 'password1234');
        $this->client->loginUser($user);

        // when
        $this->client->request('POST', '/api/logout', server: ['HTTP_SEC_FETCH_SITE' => 'cross-site']);

        // then
        self::assertResponseStatusCodeSame(403);

        // and then
        $this->client->request('GET', '/api/me');
        self::assertResponseStatusCodeSame(200);
    }

    /**
     * @return iterable<string, array{array<string, string>}>
     */
    public static function provideForeignRequestHeaders(): iterable
    {
        return [
            'another site' => [['HTTP_SEC_FETCH_SITE' => 'cross-site']],
            'another subdomain' => [['HTTP_SEC_FETCH_SITE' => 'same-site']],
            'missing header' => [[]],
        ];
    }
}
