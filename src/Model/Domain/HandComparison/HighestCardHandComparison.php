<?php

declare(strict_types=1);

namespace App\Model\Domain\HandComparison;

class HighestCardHandComparison implements HandComparisonInterface
{
    public static function compare(array $firstPlayerCards, array $secondPlayerCards): int
    {
        return KickersComparison::compare(
            $firstPlayerCards,
            $secondPlayerCards,
            KickersComparison::HIGHEST_CARD_KICKERS,
        );
    }
}
