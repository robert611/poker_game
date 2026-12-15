<?php

declare(strict_types=1);

namespace App\Model\Domain\HandComparison;

use App\Model\Domain\Hand\ThreeOfAKind;

class ThreeOfAKindHandComparison implements HandComparisonInterface
{
    public static function compare(array $firstPlayerCards, array $secondPlayerCards): int
    {
        $firstPlayerRank = ThreeOfAKind::getThreeOfAKindCardsRank($firstPlayerCards);
        $secondPlayerRank = ThreeOfAKind::getThreeOfAKindCardsRank($secondPlayerCards);

        if ($firstPlayerRank !== $secondPlayerRank) {
            if ($firstPlayerRank->getStrength() > $secondPlayerRank->getStrength()) {
                return self::FIRST_PLAYER_WINS;
            }

            return self::SECOND_PLAYER_WINS;
        }

        return KickersComparison::compare(
            ThreeOfAKind::getLeftOverCards($firstPlayerCards),
            ThreeOfAKind::getLeftOverCards($secondPlayerCards),
            KickersComparison::THREE_OF_A_KIND_KICKERS,
        );
    }
}
