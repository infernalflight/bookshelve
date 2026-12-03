<?php

namespace App\Dto\output;

use App\Entity\Loan;

final class LoanOutput
{
    public function __construct(
        public readonly int $id,
        public readonly RefOutput $book,
        public readonly RefOutput $member,
        public readonly \DateTimeImmutable $borrowedAt,
        public readonly \DateTimeImmutable $dueAt,
        public readonly ?\DateTimeImmutable $returnedAt,
        public readonly bool $overdue,
    ) {
    }

    public static function fromEntity(Loan $loan): self
    {
        return new self(
            $loan->getId(),
            new RefOutput($loan->getBook()->getId(), $loan->getBook()->getTitle()),
            new RefOutput($loan->getMember()->getId(), sprintf('%s %s', $loan->getMember()->getFirstName(), $loan->getMember()->getLastName())),
            $loan->getBorrowedAt(),
            $loan->getDueAt(),
            $loan->getReturnedAt(),
            $loan->isOverdue(),
        );
    }
}
