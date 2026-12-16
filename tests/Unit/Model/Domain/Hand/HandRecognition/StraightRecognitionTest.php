<?php

declare(strict_types=1);

namespace App\Tests\Unit\Model\Domain\Hand\HandRecognition;

use App\Model\Domain\Card;
use App\Model\Domain\CardRank;
use App\Model\Domain\CardSuit;
use App\Model\Domain\Hand\Straight;
use App\Model\Domain\Hand;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class StraightRecognitionTest extends TestCase
{
    #[Test]
    #[DataProvider('straightProvider')]
    public function canRecognizeStraight(array $cards, bool $expectedResult): void
    {
        $result = Straight::isRecognizedStraight($cards);

        self::assertSame($expectedResult, $result);
    }

    public static function straightProvider(): array
    {
        return [
            [
                [
                    Card::create(CardRank::FIVE, CardSuit::HEARTS),
                    Card::create(CardRank::JACK, CardSuit::HEARTS),
                    Card::create(CardRank::SIX, CardSuit::HEARTS),
                    Card::create(CardRank::EIGHT, CardSuit::HEARTS),
                    Card::create(CardRank::TEN, CardSuit::HEARTS),
                    Card::create(CardRank::SEVEN, CardSuit::HEARTS),
                    Card::create(CardRank::NINE, CardSuit::SPADES),
                ],
                true,
            ],
            [
                [
                    Card::create(CardRank::FIVE, CardSuit::HEARTS),
                    Card::create(CardRank::QUEEN, CardSuit::DIAMONDS),
                    Card::create(CardRank::JACK, CardSuit::DIAMONDS),
                    Card::create(CardRank::TWO, CardSuit::SPADES),
                    Card::create(CardRank::THREE, CardSuit::CLUBS),
                    Card::create(CardRank::ACE, CardSuit::HEARTS),
                    Card::create(CardRank::KING, CardSuit::SPADES),
                ],
                false,
            ],
            [
                [
                    Card::create(CardRank::FIVE, CardSuit::HEARTS),
                    Card::create(CardRank::TEN, CardSuit::DIAMONDS),
                    Card::create(CardRank::JACK, CardSuit::DIAMONDS),
                    Card::create(CardRank::SIX, CardSuit::SPADES),
                    Card::create(CardRank::QUEEN, CardSuit::CLUBS),
                    Card::create(CardRank::SEVEN, CardSuit::DIAMONDS),
                    Card::create(CardRank::EIGHT, CardSuit::DIAMONDS),
                ],
                false,
            ],
            [
                [
                    Card::create(CardRank::FOUR, CardSuit::DIAMONDS),
                    Card::create(CardRank::FIVE, CardSuit::DIAMONDS),
                    Card::create(CardRank::SIX, CardSuit::DIAMONDS),
                    Card::create(CardRank::SEVEN, CardSuit::SPADES),
                    Card::create(CardRank::EIGHT, CardSuit::DIAMONDS),
                    Card::create(CardRank::SIX, CardSuit::SPADES),
                    Card::create(CardRank::JACK, CardSuit::SPADES),
                ],
                true,
            ],
            // Ace can be the lowest card of a straight: 5-4-3-2-A
            [
                [
                    Card::create(CardRank::ACE, CardSuit::HEARTS),
                    Card::create(CardRank::TWO, CardSuit::CLUBS),
                    Card::create(CardRank::THREE, CardSuit::DIAMONDS),
                    Card::create(CardRank::FOUR, CardSuit::SPADES),
                    Card::create(CardRank::FIVE, CardSuit::HEARTS),
                    Card::create(CardRank::KING, CardSuit::CLUBS),
                    Card::create(CardRank::NINE, CardSuit::DIAMONDS),
                ],
                true,
            ],
            // Ace can be the highest card of a straight: A-K-Q-J-10
            [
                [
                    Card::create(CardRank::ACE, CardSuit::HEARTS),
                    Card::create(CardRank::KING, CardSuit::CLUBS),
                    Card::create(CardRank::QUEEN, CardSuit::DIAMONDS),
                    Card::create(CardRank::JACK, CardSuit::SPADES),
                    Card::create(CardRank::TEN, CardSuit::HEARTS),
                    Card::create(CardRank::THREE, CardSuit::CLUBS),
                    Card::create(CardRank::TWO, CardSuit::DIAMONDS),
                ],
                true,
            ],
            // Straight cannot wrap around the ace: Q-K-A-2-3
            [
                [
                    Card::create(CardRank::QUEEN, CardSuit::HEARTS),
                    Card::create(CardRank::KING, CardSuit::CLUBS),
                    Card::create(CardRank::ACE, CardSuit::DIAMONDS),
                    Card::create(CardRank::TWO, CardSuit::SPADES),
                    Card::create(CardRank::THREE, CardSuit::HEARTS),
                    Card::create(CardRank::EIGHT, CardSuit::CLUBS),
                    Card::create(CardRank::NINE, CardSuit::DIAMONDS),
                ],
                false,
            ],
        ];
    }

    #[Test]
    public function canRecognizeStraightFromAceToFiveAsHand(): void
    {
        $cards = [
            Card::create(CardRank::ACE, CardSuit::HEARTS),
            Card::create(CardRank::TWO, CardSuit::CLUBS),
            Card::create(CardRank::THREE, CardSuit::DIAMONDS),
            Card::create(CardRank::FOUR, CardSuit::SPADES),
            Card::create(CardRank::FIVE, CardSuit::HEARTS),
            Card::create(CardRank::KING, CardSuit::CLUBS),
            Card::create(CardRank::NINE, CardSuit::DIAMONDS),
        ];

        self::assertSame(Hand::STRAIGHT, Hand::recognizeHand($cards));
    }
}
