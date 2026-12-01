<?php

namespace App\DataFixtures;

use App\Entity\Author;
use App\Entity\Book;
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
        }

        $manager->flush();
    }
}
