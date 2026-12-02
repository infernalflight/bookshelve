<?php

namespace App\Dto\input;

use App\Entity\Book;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;


#[UniqueEntity(fields: ['isbn'], message: 'Cet ISBN existe déja', entityClass: Book::class)]
#[UniqueEntity(fields: ['title', 'publishedYear'], message: 'Un titre existe déja avec cette année de publication', entityClass: Book::class)]
class BookInput
{
    public function __construct(
        #[Assert\NotBlank(message: "Le titre doit être renseigné")]
        public readonly ?string $title,

        #[Assert\Isbn]
        public readonly ?string $isbn,

        #[Assert\Range(min: 1000 , max:2100, notInRangeMessage: "L'année doit être cromprise entre {{ min }} et {{ max }}")]
        public readonly ?int $publishedYear,

        #[Assert\Positive]
        public readonly ?int $authorId
    ){}
}
