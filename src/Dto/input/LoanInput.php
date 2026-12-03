<?php

namespace App\Dto\input;

use Symfony\Component\Validator\Constraints as Assert;

final class LoanInput
{
    public function __construct(
        #[Assert\Positive]
        public readonly int $bookId = 0,

        #[Assert\Positive]
        public readonly int $memberId = 0,
    ) {
    }
}
