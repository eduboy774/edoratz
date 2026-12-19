<?php

namespace Database\Factories;

use App\Enums\ProgramMode;
use App\Models\AcademyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AcademyProgram> */
class AcademyProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => ['en' => fake()->words(3, true), 'sw' => fake()->words(3, true)],
            'track' => fake()->randomElement(['Tech', 'Sales', 'Services']),
            'duration' => '3 months',
            'mode' => fake()->randomElement(ProgramMode::cases()),
            'intake_date' => now()->addMonth(),
            'is_open' => true,
            'description' => ['en' => fake()->sentence(), 'sw' => fake()->sentence()],
        ];
    }

    public function closed(): static
    {
        return $this->state(['is_open' => false]);
    }
}
