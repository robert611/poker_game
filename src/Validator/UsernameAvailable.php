<?php

declare(strict_types=1);

namespace App\Validator;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute]
class UsernameAvailable extends Constraint
{
    public string $message = 'This username is already taken.';
}
