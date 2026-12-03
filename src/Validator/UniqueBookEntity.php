<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_CLASS)]
class UniqueBookEntity extends Constraint
{
    public string $message = 'Cette entité existe déjà avec ce titre et cette date de publication.';

    public function getTargets(): string|array
    {
        return self::CLASS_CONSTRAINT;
    }
}
