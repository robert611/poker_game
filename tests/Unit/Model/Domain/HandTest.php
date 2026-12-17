<?php

declare(strict_types=1);

namespace App\Tests\Unit\Model\Domain;

use App\Model\Domain\Hand;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class HandTest extends TestCase
{
    #[Test]
    #[DataProvider('translationsProvider')]
    public function canTranslateHand(Hand $hand, string $expectedTranslation): void
    {
        self::assertSame($expectedTranslation, $hand->translate());
    }

    public static function translationsProvider(): array
    {
        return [
            [Hand::HIGHEST_CARD, 'Najwyższa karta'],
            [Hand::PAIR, 'Para'],
            [Hand::TWO_PAIRS, 'Dwie pary'],
            [Hand::THREE_OF_A_KIND, 'Trójka'],
            [Hand::STRAIGHT, 'Strit'],
            [Hand::FLUSH, 'Kolor'],
            [Hand::FULL_HOUSE, 'Full'],
            [Hand::FOUR_OF_A_KIND, 'Kareta'],
            [Hand::STRAIGHT_FLUSH, 'Poker'],
            [Hand::ROYAL_FLUSH, 'Poker królewski'],
        ];
    }
}
