<?php

declare(strict_types=1);

namespace App\Model\Domain\HandComparison;

use App\Model\Domain\CardRank;
use App\Model\Domain\Hand\TwoPairs;

class TwoPairsHandComparison implements HandComparisonInterface
{
    public static function compare(array $firstPlayerCards, array $secondPlayerCards): int
    {
        $firstHandPairsRanks = TwoPairs::getPairsCardsRanks($firstPlayerCards);
        $secondHandPairsRanks = TwoPairs::getPairsCardsRanks($secondPlayerCards);

        $firstHandPairsRanks = CardRank::sortRanksFromBiggest($firstHandPairsRanks);
        $secondHandPairsRanks = CardRank::sortRanksFromBiggest($secondHandPairsRanks);

        if ($firstHandPairsRanks[0] !== $secondHandPairsRanks[0]) {
            return $firstHandPairsRanks[0]->getStrength() <=> $secondHandPairsRanks[0]->getStrength();
        }

        if ($firstHandPairsRanks[1] !== $secondHandPairsRanks[1]) {
            return $firstHandPairsRanks[1]->getStrength() <=> $secondHandPairsRanks[1]->getStrength();
        }

        return KickersComparison::compare(
            TwoPairs::getLeftOverCards($firstPlayerCards),
            TwoPairs::getLeftOverCards($secondPlayerCards),
            KickersComparison::TWO_PAIRS_KICKERS,
        );
    }
}
