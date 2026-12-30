<?php

declare(strict_types=1);

namespace App\Validator;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute]
class EmailAvailable extends Constraint
{
    public string $message = 'This email is already used.';
}
