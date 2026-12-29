<?php

namespace App\DataFixtures;

use App\Entity\Conversation;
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
    ) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();
        $users = [];

        for ($i = 0; $i < 10; $i++) {
            $user = new User(); // 2. Use singular $user
            $hashedPassword = $this->hasher->hashPassword($user, 'password');
            $role = $i === 0 ? ["ROLE_ADMIN"] : ["ROLE_USER"];

            $user->setUsername($faker->unique()->userName())
                ->setEmail($faker->unique()->email())
                ->setRoles($role)
                ->setPassword($hashedPassword)
                ->setCreatedAt(new DateTimeImmutable());

            $manager->persist($user);
            $users[] = $user;
        }

        $manager->flush();

        $usedPairs = [];
        for ($i = 0; $i < 10; $i++) {
            $isGroup = $faker->boolean();
            $creator = $faker->randomElement($users);
            $pairKey = null;

            if (!$isGroup) {
                [$userA, $userB] = $faker->randomElements($users, 2);
                $ids = [$userA->getId(), $userB->getId()];
                sort($ids);
                $candidateKey = implode(":", $ids);

                if (isset($usedPairs[$candidateKey])) {
                    continue;
                }

                $usedPairs[$candidateKey] = true;
                $pairKey = $candidateKey;
                $creator = $userA;
            }

            $conversation = new Conversation();
            $conversation->setTitle($isGroup ? $faker->words(3, true) : null)
                ->setIsGroup($isGroup)
                ->setPairKey($pairKey)
                ->setCreatedAt(new DateTimeImmutable())
                ->setUpdatedAt(new DateTimeImmutable())
                ->setCreatedBy($creator)
                ->setLastMessage(null);

            $manager->persist($conversation);
        }

        $manager->flush();
    }
}
