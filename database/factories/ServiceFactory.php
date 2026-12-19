<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Service> */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'title' => ['en' => fake()->words(2, true), 'sw' => fake()->words(2, true)],
            'description' => ['en' => fake()->sentence(), 'sw' => fake()->sentence()],
        ];
    }
}
