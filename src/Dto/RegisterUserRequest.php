<?php

declare(strict_types=1);

namespace App\Dto;

use App\Validator\EmailAvailable;
use App\Validator\UsernameAvailable;
use Symfony\Component\Validator\Constraints as Assert;

readonly class RegisterUserRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(min: 8, max: 30)]
        #[Assert\Regex('/^\w+$/D', message: 'Use only letters a-z, digits and underscores.')]
        #[UsernameAvailable]
        public string $username,
        #[Assert\NotBlank]
        #[Assert\Email]
        #[Assert\Length(max: 180)]
        #[EmailAvailable]
        public string $email,
        #[Assert\NotBlank]
        #[Assert\Length(min: 12, max: 4096)]
        public string $password,
    ) {
    }
}
