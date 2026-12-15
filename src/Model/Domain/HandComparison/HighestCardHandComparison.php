<?php

declare(strict_types=1);

namespace App\Model\Domain\HandComparison;

use App\Model\Domain\Card;

class HighestCardHandComparison implements HandComparisonInterface
{
    /**
     * Only the five best cards make up a poker hand, so remaining cards never decide the result
     */
    private const int HAND_SIZE = 5;

    public static function compare(array $firstPlayerCards, array $secondPlayerCards): int
    {
        $firstPlayerCards = array_slice(Card::sortCardsFromTheHighest($firstPlayerCards), 0, self::HAND_SIZE);
        $secondPlayerCards = array_slice(Card::sortCardsFromTheHighest($secondPlayerCards), 0, self::HAND_SIZE);

        for ($i = 0; $i < count($firstPlayerCards); $i++) {
            if (false === isset($secondPlayerCards[$i])) {
                return self::FIRST_PLAYER_WINS;
            }

            $firstPlayerCardStrength = $firstPlayerCards[$i]->getRank()->getStrength();
            $secondPlayerCardStrength = $secondPlayerCards[$i]->getRank()->getStrength();

            if ($firstPlayerCardStrength > $secondPlayerCardStrength) {
                return self::FIRST_PLAYER_WINS;
            } else if ($firstPlayerCardStrength < $secondPlayerCardStrength) {
                return self::SECOND_PLAYER_WINS;
            }
        }

        if (count($secondPlayerCards) > count($firstPlayerCards)) {
            return self::SECOND_PLAYER_WINS;
        }

        return self::DRAW;
    }
}
