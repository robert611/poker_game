<?php

declare(strict_types=1);

namespace App\Model\Domain\HandComparison;

use App\Model\Domain\Card;

/**
 * A poker hand is made of the five best cards, so only as many kickers as fill the hand up to five cards
 * are compared, for instance three kickers for one pair or a single kicker for four of a kind.
 * Cards beyond that never decide the result.
 */
class KickersComparison
{
    public const int HIGHEST_CARD_KICKERS = 5;
    public const int ONE_PAIR_KICKERS = 3;
    public const int TWO_PAIRS_KICKERS = 1;
    public const int THREE_OF_A_KIND_KICKERS = 2;
    public const int FOUR_OF_A_KIND_KICKERS = 1;

    /**
     * Compares the strongest $kickersCount cards of both players one by one, starting from the highest
     *
     * @param Card[] $firstPlayerKickers
     * @param Card[] $secondPlayerKickers
     */
    public static function compare(array $firstPlayerKickers, array $secondPlayerKickers, int $kickersCount): int
    {
        $firstPlayerKickers = array_slice(Card::sortCardsFromTheHighest($firstPlayerKickers), 0, $kickersCount);
        $secondPlayerKickers = array_slice(Card::sortCardsFromTheHighest($secondPlayerKickers), 0, $kickersCount);

        for ($i = 0; $i < $kickersCount; $i++) {
            $firstPlayerHasCard = isset($firstPlayerKickers[$i]);
            $secondPlayerHasCard = isset($secondPlayerKickers[$i]);

            if (false === $firstPlayerHasCard && false === $secondPlayerHasCard) {
                break;
            }

            if (false === $secondPlayerHasCard) {
                return HandComparisonInterface::FIRST_PLAYER_WINS;
            }

            if (false === $firstPlayerHasCard) {
                return HandComparisonInterface::SECOND_PLAYER_WINS;
            }

            $firstPlayerCardStrength = $firstPlayerKickers[$i]->getRank()->getStrength();
            $secondPlayerCardStrength = $secondPlayerKickers[$i]->getRank()->getStrength();

            if ($firstPlayerCardStrength > $secondPlayerCardStrength) {
                return HandComparisonInterface::FIRST_PLAYER_WINS;
            } else if ($firstPlayerCardStrength < $secondPlayerCardStrength) {
                return HandComparisonInterface::SECOND_PLAYER_WINS;
            }
        }

        return HandComparisonInterface::DRAW;
    }
}
