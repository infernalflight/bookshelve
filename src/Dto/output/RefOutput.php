<?php

namespace App\Dto\output;

class RefOutput
{
    public function __construct(
        public readonly int $id,
        public readonly string $label
    ) {}
}
