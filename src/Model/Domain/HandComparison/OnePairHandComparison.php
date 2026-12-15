<?php

declare(strict_types=1);

namespace App\Model\Domain\HandComparison;

use App\Model\Domain\Hand\Pair;

class OnePairHandComparison implements HandComparisonInterface
{
    public static function compare(array $firstPlayerCards, array $secondPlayerCards): int
    {
        $firstPlayerRank = Pair::getOnePairCardsRank($firstPlayerCards);
        $secondPlayerRank = Pair::getOnePairCardsRank($secondPlayerCards);

        if ($firstPlayerRank !== $secondPlayerRank) {
            if ($firstPlayerRank->getStrength() > $secondPlayerRank->getStrength()) {
                return self::FIRST_PLAYER_WINS;
            }

            return self::SECOND_PLAYER_WINS;
        }

        return KickersComparison::compare(
            Pair::getLeftOverCards($firstPlayerCards),
            Pair::getLeftOverCards($secondPlayerCards),
            KickersComparison::ONE_PAIR_KICKERS,
        );
    }
}
