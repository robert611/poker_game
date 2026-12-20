<?php

declare(strict_types=1);

namespace App\Tests\Unit\Model\Domain\HandComparison;

use App\Model\Domain\Card;
use App\Model\Domain\CardRank;
use App\Model\Domain\CardSuit;
use App\Model\Domain\Hand;
use App\Model\Domain\HandComparison\HandComparisonInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class StraightHandComparisonTest extends TestCase
{
    /**
     * @param Card[] $firstHandCards
     * @param Card[] $secondHandCards
     */
    #[Test]
    #[DataProvider('casesProvider')]
    public function canCompareStraights(
        Hand $firstHand,
        array $firstHandCards,
        Hand $secondHand,
        array $secondHandCards,
        int $expectedResult,
    ): void {
        $result = Hand::compareHands($firstHand, $firstHandCards, $secondHand, $secondHandCards);

        self::assertSame($expectedResult, $result);
    }

    public static function casesProvider(): array
    {
        return [
            [
                Hand::STRAIGHT,
                [
                    Card::create(CardRank::KING, CardSuit::DIAMONDS),
                    Card::create(CardRank::QUEEN, CardSuit::SPADES),
                    Card::create(CardRank::JACK, CardSuit::DIAMONDS),
                    Card::create(CardRank::TEN, CardSuit::HEARTS),
                    Card::create(CardRank::NINE, CardSuit::DIAMONDS),
                ],
                Hand::STRAIGHT,
                [
                    Card::create(CardRank::TEN, CardSuit::DIAMONDS),
                    Card::create(CardRank::NINE, CardSuit::DIAMONDS),
                    Card::create(CardRank::EIGHT, CardSuit::DIAMONDS),
                    Card::create(CardRank::SEVEN, CardSuit::DIAMONDS),
                    Card::create(CardRank::SIX, CardSuit::DIAMONDS),
                ],
                HandComparisonInterface::FIRST_PLAYER_WINS,
            ],
            [
                Hand::STRAIGHT,
                [
                    Card::create(CardRank::EIGHT, CardSuit::DIAMONDS),
                    Card::create(CardRank::SEVEN, CardSuit::SPADES),
                    Card::create(CardRank::SIX, CardSuit::DIAMONDS),
                    Card::create(CardRank::FIVE, CardSuit::HEARTS),
                    Card::create(CardRank::ACE, CardSuit::HEARTS),
                    Card::create(CardRank::SIX, CardSuit::HEARTS),
                    Card::create(CardRank::FOUR, CardSuit::DIAMONDS),
                ],
                Hand::STRAIGHT,
                [
                    Card::create(CardRank::EIGHT, CardSuit::CLUBS),
                    Card::create(CardRank::SEVEN, CardSuit::CLUBS),
                    Card::create(CardRank::SIX, CardSuit::CLUBS),
                    Card::create(CardRank::FIVE, CardSuit::DIAMONDS),
                    Card::create(CardRank::TWO, CardSuit::HEARTS),
                    Card::create(CardRank::TWO, CardSuit::HEARTS),
                    Card::create(CardRank::FOUR, CardSuit::SPADES),
                ],
                HandComparisonInterface::DRAW,
            ],
            [
                Hand::STRAIGHT,
                [
                    Card::create(CardRank::EIGHT, CardSuit::DIAMONDS),
                    Card::create(CardRank::SEVEN, CardSuit::SPADES),
                    Card::create(CardRank::SIX, CardSuit::DIAMONDS),
                    Card::create(CardRank::FIVE, CardSuit::HEARTS),
                    Card::create(CardRank::ACE, CardSuit::HEARTS),
                    Card::create(CardRank::SIX, CardSuit::HEARTS),
                    Card::create(CardRank::FOUR, CardSuit::DIAMONDS),
                ],
                Hand::STRAIGHT,
                [
                    Card::create(CardRank::EIGHT, CardSuit::CLUBS),
                    Card::create(CardRank::TEN, CardSuit::CLUBS),
                    Card::create(CardRank::JACK, CardSuit::CLUBS),
                    Card::create(CardRank::QUEEN, CardSuit::DIAMONDS),
                    Card::create(CardRank::KING, CardSuit::HEARTS),
                    Card::create(CardRank::TWO, CardSuit::HEARTS),
                    Card::create(CardRank::ACE, CardSuit::SPADES),
                ],
                HandComparisonInterface::SECOND_PLAYER_WINS,
            ],
            // Straight from ace to five is the weakest one, its highest card is five
            [
                Hand::STRAIGHT,
                [
                    Card::create(CardRank::ACE, CardSuit::HEARTS),
                    Card::create(CardRank::TWO, CardSuit::CLUBS),
                    Card::create(CardRank::THREE, CardSuit::DIAMONDS),
                    Card::create(CardRank::FOUR, CardSuit::SPADES),
                    Card::create(CardRank::FIVE, CardSuit::HEARTS),
                    Card::create(CardRank::KING, CardSuit::CLUBS),
                    Card::create(CardRank::NINE, CardSuit::DIAMONDS),
                ],
                Hand::STRAIGHT,
                [
                    Card::create(CardRank::TWO, CardSuit::SPADES),
                    Card::create(CardRank::THREE, CardSuit::CLUBS),
                    Card::create(CardRank::FOUR, CardSuit::HEARTS),
                    Card::create(CardRank::FIVE, CardSuit::DIAMONDS),
                    Card::create(CardRank::SIX, CardSuit::SPADES),
                    Card::create(CardRank::KING, CardSuit::HEARTS),
                    Card::create(CardRank::NINE, CardSuit::CLUBS),
                ],
                HandComparisonInterface::SECOND_PLAYER_WINS,
            ],
            // Two straights from ace to five are a draw
            [
                Hand::STRAIGHT,
                [
                    Card::create(CardRank::ACE, CardSuit::HEARTS),
                    Card::create(CardRank::TWO, CardSuit::CLUBS),
                    Card::create(CardRank::THREE, CardSuit::DIAMONDS),
                    Card::create(CardRank::FOUR, CardSuit::SPADES),
                    Card::create(CardRank::FIVE, CardSuit::HEARTS),
                    Card::create(CardRank::KING, CardSuit::CLUBS),
                    Card::create(CardRank::NINE, CardSuit::DIAMONDS),
                ],
                Hand::STRAIGHT,
                [
                    Card::create(CardRank::ACE, CardSuit::SPADES),
                    Card::create(CardRank::TWO, CardSuit::DIAMONDS),
                    Card::create(CardRank::THREE, CardSuit::HEARTS),
                    Card::create(CardRank::FOUR, CardSuit::CLUBS),
                    Card::create(CardRank::FIVE, CardSuit::SPADES),
                    Card::create(CardRank::QUEEN, CardSuit::HEARTS),
                    Card::create(CardRank::EIGHT, CardSuit::CLUBS),
                ],
                HandComparisonInterface::DRAW,
            ],
            // Straight from ten to ace beats straight from ace to five
            [
                Hand::STRAIGHT,
                [
                    Card::create(CardRank::ACE, CardSuit::SPADES),
                    Card::create(CardRank::TWO, CardSuit::DIAMONDS),
                    Card::create(CardRank::THREE, CardSuit::HEARTS),
                    Card::create(CardRank::FOUR, CardSuit::CLUBS),
                    Card::create(CardRank::FIVE, CardSuit::SPADES),
                    Card::create(CardRank::QUEEN, CardSuit::HEARTS),
                    Card::create(CardRank::EIGHT, CardSuit::CLUBS),
                ],
                Hand::STRAIGHT,
                [
                    Card::create(CardRank::ACE, CardSuit::HEARTS),
                    Card::create(CardRank::KING, CardSuit::CLUBS),
                    Card::create(CardRank::QUEEN, CardSuit::DIAMONDS),
                    Card::create(CardRank::JACK, CardSuit::SPADES),
                    Card::create(CardRank::TEN, CardSuit::HEARTS),
                    Card::create(CardRank::THREE, CardSuit::CLUBS),
                    Card::create(CardRank::TWO, CardSuit::DIAMONDS),
                ],
                HandComparisonInterface::SECOND_PLAYER_WINS,
            ],
        ];
    }
}
