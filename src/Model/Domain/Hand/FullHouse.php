<?php

declare(strict_types=1);

namespace App\Model\Domain\Hand;

use App\Model\Domain\Card;
use App\Model\Domain\CardRank;
use App\Model\Domain\Hand;

class FullHouse
{
    /**
     * The highest three of a kind makes the three. The pair is the highest of the remaining ranks with
     * at least two cards, so with seven cards it can also be two cards of a second, lower three of a kind.
     *
     * @param Card[] $cards
     * @return array{threeCards: Card[], pair: Card[]}
     */
    public static function getFullHouseCards(array $cards): array
    {
        // Ranks are ordered from the highest, so the first matching rank is always the strongest one
        $ranksCards = Hand::getRanksWithTheirCards($cards);

        $threeCards = [];
        $pair = [];

        foreach ($ranksCards as $rankCards) {
            if (count($rankCards) === 3) {
                $threeCards = $rankCards;
                break;
            }
        }

        foreach ($ranksCards as $rankCards) {
            if ($rankCards === $threeCards) {
                continue;
            }

            if (count($rankCards) === 2 || count($rankCards) === 3) {
                $pair = array_slice($rankCards, 0, 2);
                break;
            }
        }

        if (empty($threeCards) || empty($pair)) {
            return ['threeCards' => [], 'pair' => []];
        }

        return ['threeCards' => $threeCards, 'pair' => $pair];
    }

    /**
     * @param Card[] $cards
     * @return array{threeCardsRank: ?CardRank, pairRank: ?CardRank}
     */
    public static function getFullHouseCardsRanks(array $cards): array
    {
        $fullHouseCards = self::getFullHouseCards($cards);

        $threeCards = $fullHouseCards['threeCards'];
        $pair = $fullHouseCards['pair'];

        $threeCardsRank = isset($threeCards[0]) ? $threeCards[0]->getRank() : null;
        $pairRank = isset($pair[0]) ? $pair[0]->getRank() : null;

        return ['threeCardsRank' => $threeCardsRank, 'pairRank' => $pairRank];
    }

    /**
     * @param Card[] $cards
     */
    public static function isRecognizedFullHouse(array $cards): bool
    {
        return false === empty(self::getFullHouseCards($cards)['threeCards']);
    }
}
