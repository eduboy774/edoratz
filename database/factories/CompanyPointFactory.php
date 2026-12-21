<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\CompanyPoint;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CompanyPoint> */
class CompanyPointFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'title' => ['en' => fake()->words(2, true), 'sw' => fake()->words(2, true)],
            'text' => ['en' => fake()->sentence(), 'sw' => fake()->sentence()],
        ];
    }
}
