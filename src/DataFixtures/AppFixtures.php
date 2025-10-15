<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\User;
use App\Entity\Booking;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        $books = [];
        for($i = 0; $i < 10; $i++){
            $book = new Book();

            $book->setTitle(ucfirst($faker->words(3, true)))
                ->setDescription($faker->paragraph(2))
                ->setAuthor($faker->name())
                ->setCategory($faker->word())
                ->setPublishedAt(\DateTimeImmutable::createFromMutable($faker->dateTime()));

            $manager->persist($book);
            $books[] = $book;
        }

        $users = [];
        for($i = 0; $i < 5; $i++){
            $user = new User();
            
            $user->setName($faker->name())
                ->setEmail($faker->unique()->email());
            
            $manager->persist($user);
            $users[] = $user;
        }

        $statuses = ['active', 'cancelled', 'completed'];
        for($i = 0; $i < 15; $i++){
            $booking = new Booking();
            
            $startDate = \DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-1 month', '+1 month'));
            $endDate = \DateTimeImmutable::createFromMutable($faker->dateTimeBetween($startDate->format('Y-m-d'), '+2 months'));
            
            $booking->setBook($faker->randomElement($books))
                ->setUser($faker->randomElement($users))
                ->setStartDate($startDate)
                ->setEndDate($endDate)
                ->setStatus($faker->randomElement($statuses));
            
            $manager->persist($booking);
        }

        $manager->flush();
    }
}
