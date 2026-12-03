<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_CLASS)]
class UniqueBookIsbn extends Constraint
{
    public string $message = 'Cet ISBN existe déjà.';

    public function getTargets(): string|array
    {
        return self::CLASS_CONSTRAINT;
    }
}
