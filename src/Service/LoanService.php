<?php

namespace App\Service;

use App\Entity\Book;
use App\Entity\Loan;
use App\Entity\Member;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class LoanService
{

    public function __construct(private readonly EntityManagerInterface $em) {}

    public function borrow(Book $book, Member $member): Loan
    {
        if (!$book->isAvailable()) {
            throw new ConflictHttpException('Ce livre est déja emprunté');
        }

        if ($member->hasLateBooks()) {
            throw new ConflictHttpException('Vous avez des retards !!');
        }

        $loan = new Loan();

        $loan->setMember($member);
        $loan->setBook($book);

        $this->em->persist($loan);
        $this->em->flush();

        return $loan;
    }

    public function giveBack(Loan $loan): Loan
    {
        if ($loan->getReturnedAt() !== null) {
            throw new ConflictHttpException("Ce livre a déja été rendu.");
        }

        $loan->setReturnedAt(new \DateTimeImmutable());
        $this->em->flush();

        return $loan;
    }

}
