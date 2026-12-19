<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Enquiry> */
class EnquiryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'name' => fake()->name(),
            'phone' => fake()->numerify('+2557########'),
            'email' => fake()->safeEmail(),
            'message' => fake()->paragraph(),
            'source_page' => '/contact',
            'ip' => fake()->ipv4(),
        ];
    }
}
