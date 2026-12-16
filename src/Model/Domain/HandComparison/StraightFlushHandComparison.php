<?php

declare(strict_types=1);

namespace App\Model\Domain\HandComparison;

use App\Model\Domain\Hand\StraightFlush;

class StraightFlushHandComparison implements HandComparisonInterface
{
    public static function compare(array $firstPlayerCards, array $secondPlayerCards): int
    {
        // Suit does not matter. The suit of a flush does not affect the value.
        // If two players have a flush, they compare the largest value card in the flush to
        // determine the winner. If the highest value card is the same, they compare their next
        // highest cards.
        // In a straight flush from ace to five the highest card is five.

        $firstPlayerCards = StraightFlush::getCardsComprisingStraightFlush($firstPlayerCards);
        $secondPlayerCards = StraightFlush::getCardsComprisingStraightFlush($secondPlayerCards);

        $firstPlayerHighestStrength = isset($firstPlayerCards[0]) ? $firstPlayerCards[0]->getRank()->getStrength() : 0;
        $secondPlayerHighestStrength = isset($secondPlayerCards[0])
            ? $secondPlayerCards[0]->getRank()->getStrength()
            : 0;

        if ($firstPlayerHighestStrength > $secondPlayerHighestStrength) {
            return self::FIRST_PLAYER_WINS;
        }

        if ($firstPlayerHighestStrength < $secondPlayerHighestStrength) {
            return self::SECOND_PLAYER_WINS;
        }

        return self::DRAW;
    }
}
