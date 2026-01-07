<?php

namespace App\DataFixtures;

use App\Entity\Patient;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class PatientFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        for ($i = 1; $i <= 15; $i++) {
            $patient = new Patient();

            $patient->setPrenom($faker->firstName());
            $patient->setNom($faker->lastName());
            $patient->setAdresse($faker->address());
            $patient->setTelephone($faker->phoneNumber());

            $patient->setLogin('patient'.$i);

            $patient->setPassword('pass1234');

            $manager->persist($patient);
        }

        $manager->flush();
    }
}
