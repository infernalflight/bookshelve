<?php

namespace App\DataFixtures;

use App\Entity\Book;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        for ($i = 0; $i < 100; $i++) {
            $book = new Book();
            $book->setTitle(ucfirst($faker->words(4, true)))
                ->setIsbn($faker->isbn13())
                ->setPublishedYear($faker->numberBetween(1850, (new \DateTime())->format('Y')));

            $manager->persist($book);
        }

        $manager->flush();
    }
}
