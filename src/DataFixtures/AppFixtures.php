<?php

namespace App\DataFixtures;

use App\Factory\CourseFactory;
use App\Factory\InstructorFactory;
use App\Factory\ProgramFactory;
use App\Factory\ReferenceFactory;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        ReferenceFactory::createMany(50);
        InstructorFactory::createMany(25);
        ProgramFactory::createMany(5);
        CourseFactory::createMany(50, function() {
            return [
                'responsible' => InstructorFactory::random(),
                'teachers' => InstructorFactory::randomRange(1,3),
                'programs' => ProgramFactory::randomRange(1,5),
                'refs' => ReferenceFactory::randomRange(1,2),
            ]; });
        $manager->flush();
    }
}
