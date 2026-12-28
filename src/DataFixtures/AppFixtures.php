<?php

namespace App\DataFixtures;

use App\Entity\User;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
    )
    {}

    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        $faker = Factory::create();

        for ($i=0; $i < 10; $i++) {
            $user = new User();
            $hashedPassword = $this->hasher->hashPassword($user, 'password');
            $role = $i === 0 ? ["ROLE_ADMIN"] : ["ROLE_USER"];
            $user->setUsername($faker->unique()->userName())
                ->setEmail($faker->email())
                ->setRoles($role)
                ->setPassword($hashedPassword)
                ->setCreatedAt(new DateTimeImmutable());
            $manager->persist($user);
        }

        $manager->flush();
    }
}
