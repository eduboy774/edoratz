<?php

namespace Database\Factories;

use App\Models\AcademyApplication;
use App\Models\AcademyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AcademyApplication> */
class AcademyApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'program_id' => AcademyProgram::factory(),
            'full_name' => fake()->name(),
            'phone' => fake()->numerify('+2557########'),
            'email' => fake()->safeEmail(),
            'region' => 'Dodoma',
            'institution' => 'Test College',
            'course' => 'Test course',
            'graduation_year' => now()->year,
            'motivation' => fake()->paragraph(),
            'cv_path' => 'cvs/'.fake()->uuid().'.pdf',
        ];
    }
}
