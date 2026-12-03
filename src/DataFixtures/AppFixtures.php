<?php

namespace App\DataFixtures;

use App\Entity\Author;
use App\Entity\Book;
use App\Entity\Loan;
use App\Entity\Member;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        $authors = [];
        for ($i = 0; $i < 50; $i++) {
            $author = new Author();
            $author->setFirstName($faker->firstName())
                ->setLastName($faker->lastName())
                ->setBirthYear($faker->numberBetween(1830, (new \DateTimeImmutable('-20 years'))->format('Y')));

            $manager->persist($author);
            $authors[] = $author;
        }

        $manager->flush();

        $books = [];
        for ($i = 0; $i < 100; $i++) {
            $book = new Book();
            $book->setTitle(ucfirst($faker->words(4, true)))
                ->setIsbn($faker->isbn13())
                ->setAuthor($faker->randomElement($authors));

            $minYearPublished = $book->getAuthor()->getBirthYear() + 18;
            $book->setPublishedYear(
                $faker->numberBetween($minYearPublished,
                    min($minYearPublished + 60, (new \DateTimeImmutable())->format('Y'))
                )
            );

            $manager->persist($book);
            $books[] = $book;
        }

        $manager->flush();

        $members = [];
        for ($i = 0; $i < 15; $i++) {
            $member = (new Member())
                ->setFirstName($faker->firstName())
                ->setLastName($faker->lastName())
                ->setEmail($faker->unique()->safeEmail())
                ->setRegisteredAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-3 years', '-1 month')));
            $manager->persist($member);
            $members[] = $member;
        }

        $shuffled = $books;
        shuffle($shuffled);

        foreach (array_slice($shuffled, 0, 25) as $index => $book) {
            $borrowedAt = new \DateTimeImmutable('-' . $faker->numberBetween(1, 60) . ' days');
            $loan = $this->makeLoan($book, $faker->randomElement($members), $borrowedAt);

            // 40 % des emprunts récents ont déjà été rendus
            if ($faker->boolean(40)) {
                $loan->setReturnedAt($borrowedAt->modify('+' . $faker->numberBetween(1, 20) . ' days'));
            }
            $manager->persist($loan);

            // Les 10 premiers ont aussi un très ancien emprunt rendu (historique)
            if ($index < 10) {
                $oldBorrowedAt = new \DateTimeImmutable('-' . $faker->numberBetween(90, 200) . ' days');
                $old = $this->makeLoan($book, $faker->randomElement($members), $oldBorrowedAt);
                $old->setReturnedAt($oldBorrowedAt->modify('+' . $faker->numberBetween(5, 25) . ' days'));
                $manager->persist($old);
            }
        }

        $manager->flush();
    }

    private function makeLoan(Book $book, Member $member, \DateTimeImmutable $borrowedAt): Loan
    {
        $loan = (new Loan())
            ->setBorrowedAt($borrowedAt)
            ->setDueAt($borrowedAt->modify('+21 days'));

        $book->addLoan($loan);
        $member->addLoan($loan);

        return $loan;
    }

}
