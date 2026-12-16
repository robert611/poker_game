<?php

declare(strict_types=1);

namespace App\Model\Domain\HandComparison;

use App\Model\Domain\Hand\Straight;

class StraightHandComparison implements HandComparisonInterface
{
    public static function compare(array $firstPlayerCards, array $secondPlayerCards): int
    {
        // Straights are compared only by their highest card, as the rest of the straight follows from it.
        // In a straight from ace to five the highest card is five, so it is the weakest straight.

        $firstPlayerHighestRank = Straight::getStraightHighestRank($firstPlayerCards);
        $secondPlayerHighestRank = Straight::getStraightHighestRank($secondPlayerCards);

        $firstPlayerHighestStrength = $firstPlayerHighestRank?->getStrength() ?? 0;
        $secondPlayerHighestStrength = $secondPlayerHighestRank?->getStrength() ?? 0;

        if ($firstPlayerHighestStrength > $secondPlayerHighestStrength) {
            return self::FIRST_PLAYER_WINS;
        }

        if ($firstPlayerHighestStrength < $secondPlayerHighestStrength) {
            return self::SECOND_PLAYER_WINS;
        }

        return self::DRAW;
    }
}
