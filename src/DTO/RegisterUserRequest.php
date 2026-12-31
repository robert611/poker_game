<?php

declare(strict_types=1);

namespace App\DTO;

use App\Validator\EmailAvailable;
use App\Validator\UsernameAvailable;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

readonly class RegisterUserRequest
{
    /** Words that could be used to impersonate the staff or the game itself */
    private const array FORBIDDEN_USERNAME_WORDS = [
        'admin',
        'moderator',
        'support',
        'helpdesk',
        'obsluga',
        'pomoc',
        'staff',
        'security',
        'webmaster',
        'superuser',
        'super_user',
        'official',
        'oficjaln',
        'dealer',
        'krupier',
        'pokergame',
        'poker_game',
    ];

    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(min: 8, max: 30)]
        #[Assert\Regex('/^\w+$/D', message: 'user.username.invalid_characters')]
        #[UsernameAvailable]
        public string $username,
        #[Assert\NotBlank]
        #[Assert\Email]
        #[Assert\Length(max: 180)]
        #[EmailAvailable]
        public string $email,
        #[Assert\NotBlank]
        #[Assert\Length(min: 12, max: 64)]
        public string $password,
    ) {
    }

    #[Assert\Callback]
    public function validateUsernameDoesNotContainForbiddenWords(ExecutionContextInterface $context): void
    {
        $username = strtolower($this->username);

        foreach (self::FORBIDDEN_USERNAME_WORDS as $word) {
            if (str_contains($username, $word)) {
                $context
                    ->buildViolation('user.username.forbidden_word')
                    ->setParameter('{{ word }}', $word)
                    ->atPath('username')
                    ->addViolation();

                return;
            }
        }
    }

    #[Assert\Callback]
    public function validatePasswordDoesNotContainUserData(ExecutionContextInterface $context): void
    {
        $password = strtolower($this->password);

        $containsUserData = false;

        if (strlen($this->username) > 0 && str_contains($password, strtolower($this->username))) {
            $containsUserData = true;
        }

        if (strlen($this->email) > 0 && str_contains($password, strtolower($this->email))) {
            $containsUserData = true;
        }

        if ($containsUserData) {
            $context
                ->buildViolation('user.password.contains_user_data')
                ->atPath('password')
                ->addViolation();
        }
    }
}
