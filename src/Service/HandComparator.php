<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Domain\Hand;
use App\Model\Domain\HandComparison\HandComparisonInterface;
use App\Model\GameResult;
use App\Model\UserCards;
use App\Model\UserResult;

class HandComparator
{
    /**
     * @param UserCards[] $usersCards
     */
    public function compareHands(array $usersCards): GameResult
    {
        usort($usersCards, fn (UserCards $a, UserCards $b) => self::compare($b, $a));

        $userResults = [];
        $currentPlace = 1;

        foreach ($usersCards as $key => $userCards) {
            $isDrawWithPreviousUser =
                isset($usersCards[$key - 1])
                && HandComparisonInterface::DRAW === self::compare($usersCards[$key - 1], $userCards);

            if (false === $isDrawWithPreviousUser) {
                $currentPlace = $key + 1;
            }

            $userResults[] = UserResult::create(
                $userCards->getUserId(),
                $userCards->getCards(),
                $currentPlace,
                $userCards->getHand(),
            );
        }

        return GameResult::create($userResults);
    }

    private static function compare(UserCards $first, UserCards $second): int
    {
        return Hand::compareHands($first->getHand(), $first->getCards(), $second->getHand(), $second->getCards());
    }
}
