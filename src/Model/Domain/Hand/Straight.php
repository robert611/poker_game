<?php

declare(strict_types=1);

namespace App\Model\Domain\Hand;

use App\Model\Domain\Card;
use App\Model\Domain\CardRank;

class Straight
{
    /**
     * @param Card[] $cards
     * @return Card[]
     */
    public static function getLongestSequenceOfCards(array $cards): array
    {
        $cards = self::sortCardsForSequence($cards);

        $sequences = [[]];

        foreach ($cards as $key => $card) {
            if (false === isset($cards[$key - 1])) {
                $sequences[array_key_last($sequences)][] = $card;
                continue;
            }

            $previousSuitCard = $cards[$key - 1];

            if (CardRank::isRankTheSame($previousSuitCard->getRank(), $card->getRank())) {
                continue;
            }

            $isNextLowerInStraight = CardRank::isNextLowerInStraight(
                $previousSuitCard->getRank(),
                $card->getRank(),
            );

            if ($isNextLowerInStraight) {
                $sequences[array_key_last($sequences)][] = $card;
                continue;
            }

            $sequences[] = [$card];
        }

        $longestSequence = [];

        // Extract the longest sequence
        // Note that sequences are sorted from one with the highest cards
        foreach ($sequences as $sequence) {
            if (count($sequence) > count($longestSequence)) {
                $longestSequence = $sequence;
            }
        }

        return $longestSequence;
    }

    /**
     * Sorts cards from the highest and repeats an ace at the end, because in a straight an ace can also be
     * the lowest card, for instance A-K-2 is sorted as A-K-2-A
     *
     * @param Card[] $cards
     * @return Card[]
     */
    public static function sortCardsForSequence(array $cards): array
    {
        $cards = Card::sortCardsFromTheHighest($cards);

        if (isset($cards[0]) && $cards[0]->getRank() === CardRank::ACE) {
            $cards[] = $cards[0];
        }

        return $cards;
    }

    /**
     * Returns the highest card rank of the straight, which decides between two straights.
     * For a straight from ace to five it is five, because there the ace is the lowest card.
     *
     * @param Card[] $cards
     */
    public static function getStraightHighestRank(array $cards): ?CardRank
    {
        $longestSequence = self::getLongestSequenceOfCards($cards);

        if (count($longestSequence) < 5) {
            return null;
        }

        return $longestSequence[0]->getRank();
    }

    /**
     * @param Card[] $cards
     */
    public static function isRecognizedStraight(array $cards): bool
    {
        // A straight in Hold 'Em is the same as a straight in other poker games:
        // five cards, of more than one suit, in sequence (e.g., 5,6,7,8,9)

        $longestSequence = self::getLongestSequenceOfCards($cards);

        if (count($longestSequence) >= 5) {
            return true;
        }

        return false;
    }
}
