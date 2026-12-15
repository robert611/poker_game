<?php

declare(strict_types=1);

namespace App\Tests\Unit\Model\Domain\HandComparison;

use App\Model\Domain\Card;
use App\Model\Domain\CardRank;
use App\Model\Domain\CardSuit;
use App\Model\Domain\HandComparison\HandComparisonInterface;
use App\Model\Domain\HandComparison\KickersComparison;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class KickersComparisonTest extends TestCase
{
    /**
     * @param Card[] $firstPlayerKickers
     * @param Card[] $secondPlayerKickers
     */
    #[Test]
    #[DataProvider('casesProvider')]
    public function canCompareKickers(
        array $firstPlayerKickers,
        array $secondPlayerKickers,
        int $kickersCount,
        int $expectedResult,
    ): void {
        $result = KickersComparison::compare($firstPlayerKickers, $secondPlayerKickers, $kickersCount);

        self::assertSame($expectedResult, $result);
    }

    public static function casesProvider(): array
    {
        return [
            'highest kicker decides' => [
                [
                    Card::create(CardRank::KING, CardSuit::DIAMONDS),
                    Card::create(CardRank::TWO, CardSuit::SPADES),
                ],
                [
                    Card::create(CardRank::QUEEN, CardSuit::HEARTS),
                    Card::create(CardRank::JACK, CardSuit::CLUBS),
                ],
                KickersComparison::THREE_OF_A_KIND_KICKERS,
                HandComparisonInterface::FIRST_PLAYER_WINS,
            ],
            'cards are compared from the highest regardless of the given order' => [
                [
                    Card::create(CardRank::TWO, CardSuit::SPADES),
                    Card::create(CardRank::NINE, CardSuit::DIAMONDS),
                    Card::create(CardRank::KING, CardSuit::DIAMONDS),
                ],
                [
                    Card::create(CardRank::KING, CardSuit::HEARTS),
                    Card::create(CardRank::TEN, CardSuit::CLUBS),
                    Card::create(CardRank::THREE, CardSuit::CLUBS),
                ],
                KickersComparison::ONE_PAIR_KICKERS,
                HandComparisonInterface::SECOND_PLAYER_WINS,
            ],
            'last counted kicker decides' => [
                [
                    Card::create(CardRank::ACE, CardSuit::DIAMONDS),
                    Card::create(CardRank::JACK, CardSuit::SPADES),
                    Card::create(CardRank::SIX, CardSuit::SPADES),
                ],
                [
                    Card::create(CardRank::ACE, CardSuit::HEARTS),
                    Card::create(CardRank::JACK, CardSuit::CLUBS),
                    Card::create(CardRank::FIVE, CardSuit::CLUBS),
                ],
                KickersComparison::ONE_PAIR_KICKERS,
                HandComparisonInterface::FIRST_PLAYER_WINS,
            ],
            'cards beyond the kickers count do not decide' => [
                [
                    Card::create(CardRank::ACE, CardSuit::DIAMONDS),
                    Card::create(CardRank::JACK, CardSuit::SPADES),
                    Card::create(CardRank::TWO, CardSuit::SPADES),
                ],
                [
                    Card::create(CardRank::ACE, CardSuit::HEARTS),
                    Card::create(CardRank::JACK, CardSuit::CLUBS),
                    Card::create(CardRank::TEN, CardSuit::CLUBS),
                ],
                KickersComparison::THREE_OF_A_KIND_KICKERS,
                HandComparisonInterface::DRAW,
            ],
            'player with fewer kickers loses when the rest is equal' => [
                [
                    Card::create(CardRank::ACE, CardSuit::DIAMONDS),
                ],
                [
                    Card::create(CardRank::ACE, CardSuit::HEARTS),
                    Card::create(CardRank::TWO, CardSuit::CLUBS),
                ],
                KickersComparison::THREE_OF_A_KIND_KICKERS,
                HandComparisonInterface::SECOND_PLAYER_WINS,
            ],
            'no kickers is a draw' => [
                [],
                [],
                KickersComparison::ONE_PAIR_KICKERS,
                HandComparisonInterface::DRAW,
            ],
        ];
    }
}
