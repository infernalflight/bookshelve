<?php

namespace App\Dto;


use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Validator\Constraints as Assert;

class BookQuery
{
    public function __construct(
        public readonly ?string $title,

        #[Assert\Positive(message: 'Une année doit être positive')]
        #[Assert\Range(notInRangeMessage: "L'année doit être postérieure à {{ min }} et antérieure à {{ max }}", min: 1000, max: 2100)]
        public readonly ?int $year,

        #[Assert\Positive]
        #[SerializedName('start_year')]
        public readonly ?int $startYear,

        #[Assert\Positive]
        #[Assert\GreaterThan(propertyPath: 'startYear')]
        #[SerializedName('end_year')]
        public readonly ?int $endYear,

        #[Assert\Isbn(message: "Cet ISBN n'est pas accepté")]
        public readonly ?string $isbn
    ) {}

}
