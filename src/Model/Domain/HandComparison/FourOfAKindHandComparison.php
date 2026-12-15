<?php

declare(strict_types=1);

namespace App\Model\Domain\HandComparison;

use App\Model\Domain\Hand\FourOfAKind;

class FourOfAKindHandComparison implements HandComparisonInterface
{
    public static function compare(array $firstPlayerCards, array $secondPlayerCards): int
    {
        $firstPlayerFourOfAKindRank = FourOfAKind::getFourOfAKindRank($firstPlayerCards);
        $secondPlayerFourOfAKindRank = FourOfAKind::getFourOfAKindRank($secondPlayerCards);

        if ($firstPlayerFourOfAKindRank !== $secondPlayerFourOfAKindRank) {
            return $firstPlayerFourOfAKindRank->getStrength() <=> $secondPlayerFourOfAKindRank->getStrength();
        }

        return KickersComparison::compare(
            FourOfAKind::getLeftOverCards($firstPlayerCards),
            FourOfAKind::getLeftOverCards($secondPlayerCards),
            KickersComparison::FOUR_OF_A_KIND_KICKERS,
        );
    }
}
