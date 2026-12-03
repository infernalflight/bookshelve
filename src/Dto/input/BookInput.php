<?php

namespace App\Dto\input;

use App\Validator\UniqueBookEntity;
use App\Validator\UniqueBookIsbn;
use Symfony\Component\Validator\Constraints as Assert;


#[UniqueBookIsbn(groups: ['post', 'put'])]
#[UniqueBookEntity(groups: ['post', 'put'])]
class BookInput
{
    public function __construct(

        #[Assert\NotBlank(groups: ['post', 'put'], message: "Le titre doit être renseigné")]
        public readonly ?string $title,

        #[Assert\Isbn(groups: ['post', 'put'])]
        public readonly ?string $isbn,

        #[Assert\Range(groups: ['post', 'put'], min: 1000 , max:2100, notInRangeMessage: "L'année doit être cromprise entre {{ min }} et {{ max }}")]
        public readonly ?int $publishedYear,

        #[Assert\Positive(groups: ['post', 'put'])]
        public readonly ?int $authorId
    ){}
}
