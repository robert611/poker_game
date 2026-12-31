<?php

declare(strict_types=1);

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

/**
 * Priority 9 runs it just before the firewall (8), which handles login and logout
 */
#[AsEventListener(priority: 9)]
class CsrfProtectionListener
{
    public function __invoke(RequestEvent $event): void
    {
        $request = $event->getRequest();

        if ($request->isMethodSafe()) {
            return;
        }

        // shortcut: browsers send this header only over HTTPS or on localhost, check Origin too if plain HTTP is needed
        if ($request->headers->get('Sec-Fetch-Site') !== 'same-origin') {
            throw new AccessDeniedHttpException('Only requests from the application itself are allowed.');
        }
    }
}
