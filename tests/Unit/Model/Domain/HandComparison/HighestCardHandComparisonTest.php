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

class HighestCardHandComparisonTest extends TestCase
{
    #[Test]
    #[DataProvider('casesProvider')]
    public function canCompareDifferentHands(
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
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::FOUR, CardSuit::DIAMONDS),
                    Card::create(CardRank::THREE, CardSuit::DIAMONDS),
                    Card::create(CardRank::SEVEN, CardSuit::DIAMONDS),
                ],
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::FIVE, CardSuit::DIAMONDS),
                    Card::create(CardRank::TEN, CardSuit::DIAMONDS),
                    Card::create(CardRank::ACE, CardSuit::DIAMONDS),
                ],
                HandComparisonInterface::SECOND_PLAYER_WINS,
            ],
            [
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::FOUR, CardSuit::DIAMONDS),
                    Card::create(CardRank::THREE, CardSuit::DIAMONDS),
                    Card::create(CardRank::SEVEN, CardSuit::DIAMONDS),
                ],
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::FIVE, CardSuit::DIAMONDS),
                    Card::create(CardRank::TWO, CardSuit::DIAMONDS),
                    Card::create(CardRank::SEVEN, CardSuit::DIAMONDS),
                ],
                HandComparisonInterface::SECOND_PLAYER_WINS,
            ],
            [
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::THREE, CardSuit::DIAMONDS),
                    Card::create(CardRank::TWO, CardSuit::DIAMONDS),
                    Card::create(CardRank::ACE, CardSuit::DIAMONDS),
                ],
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::FIVE, CardSuit::DIAMONDS),
                    Card::create(CardRank::TWO, CardSuit::DIAMONDS),
                    Card::create(CardRank::SEVEN, CardSuit::DIAMONDS),
                ],
                HandComparisonInterface::FIRST_PLAYER_WINS,
            ],
            // Same highest card, second card decides
            [
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::ACE, CardSuit::DIAMONDS),
                    Card::create(CardRank::KING, CardSuit::SPADES),
                    Card::create(CardRank::NINE, CardSuit::HEARTS),
                    Card::create(CardRank::SEVEN, CardSuit::CLUBS),
                    Card::create(CardRank::FOUR, CardSuit::DIAMONDS),
                ],
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::ACE, CardSuit::SPADES),
                    Card::create(CardRank::QUEEN, CardSuit::HEARTS),
                    Card::create(CardRank::JACK, CardSuit::DIAMONDS),
                    Card::create(CardRank::EIGHT, CardSuit::CLUBS),
                    Card::create(CardRank::THREE, CardSuit::SPADES),
                ],
                HandComparisonInterface::FIRST_PLAYER_WINS,
            ],
            // Only the fifth card decides
            [
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::ACE, CardSuit::DIAMONDS),
                    Card::create(CardRank::KING, CardSuit::SPADES),
                    Card::create(CardRank::NINE, CardSuit::HEARTS),
                    Card::create(CardRank::SEVEN, CardSuit::CLUBS),
                    Card::create(CardRank::THREE, CardSuit::DIAMONDS),
                ],
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::ACE, CardSuit::SPADES),
                    Card::create(CardRank::KING, CardSuit::HEARTS),
                    Card::create(CardRank::NINE, CardSuit::DIAMONDS),
                    Card::create(CardRank::SEVEN, CardSuit::SPADES),
                    Card::create(CardRank::FOUR, CardSuit::CLUBS),
                ],
                HandComparisonInterface::SECOND_PLAYER_WINS,
            ],
            // Same ranks in different suits is a draw
            [
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::ACE, CardSuit::DIAMONDS),
                    Card::create(CardRank::KING, CardSuit::SPADES),
                    Card::create(CardRank::NINE, CardSuit::HEARTS),
                    Card::create(CardRank::SEVEN, CardSuit::CLUBS),
                    Card::create(CardRank::FOUR, CardSuit::DIAMONDS),
                ],
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::ACE, CardSuit::SPADES),
                    Card::create(CardRank::KING, CardSuit::HEARTS),
                    Card::create(CardRank::NINE, CardSuit::DIAMONDS),
                    Card::create(CardRank::SEVEN, CardSuit::SPADES),
                    Card::create(CardRank::FOUR, CardSuit::CLUBS),
                ],
                HandComparisonInterface::DRAW,
            ],
            // Out of seven cards only the five best count, sixth card does not decide
            [
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::ACE, CardSuit::DIAMONDS),
                    Card::create(CardRank::KING, CardSuit::SPADES),
                    Card::create(CardRank::QUEEN, CardSuit::HEARTS),
                    Card::create(CardRank::JACK, CardSuit::CLUBS),
                    Card::create(CardRank::NINE, CardSuit::DIAMONDS),
                    Card::create(CardRank::THREE, CardSuit::SPADES),
                    Card::create(CardRank::TWO, CardSuit::HEARTS),
                ],
                Hand::HIGHEST_CARD,
                [
                    Card::create(CardRank::ACE, CardSuit::SPADES),
                    Card::create(CardRank::KING, CardSuit::HEARTS),
                    Card::create(CardRank::QUEEN, CardSuit::DIAMONDS),
                    Card::create(CardRank::JACK, CardSuit::SPADES),
                    Card::create(CardRank::NINE, CardSuit::CLUBS),
                    Card::create(CardRank::FOUR, CardSuit::DIAMONDS),
                    Card::create(CardRank::TWO, CardSuit::CLUBS),
                ],
                HandComparisonInterface::DRAW,
            ],
        ];
    }
}
