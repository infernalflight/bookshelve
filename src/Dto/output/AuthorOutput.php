<?php

namespace App\Dto\output;

use App\Entity\Author;

class AuthorOutput
{
    public function __construct(
        public readonly int $id,
        public readonly string $firstName,
        public readonly string $lastName,
        public readonly ?int $birthYear,
        public readonly int $bookCount,
        public readonly array $books,
    ) {}

    public static function fromEntity(Author $author): self
    {
        return new self(
            $author->getId(),
            $author->getFirstName(),
            $author->getLastName(),
            $author->getBirthYear(),
            $author->getBooks()->count(),
            array_map(
                fn($book) => new RefOutput($book->getId(), sprintf('%s (%d)', $book->getTitle(), $book->getPublishedYear())),
                $author->getBooks()->toArray()
            )
        );
    }
}
