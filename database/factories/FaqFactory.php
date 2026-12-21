<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Faq> */
class FaqFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'question' => ['en' => fake()->sentence().'?', 'sw' => fake()->sentence().'?'],
            'answer' => ['en' => fake()->paragraph(), 'sw' => fake()->paragraph()],
        ];
    }

    /** A question about the whole group. */
    public function forGroup(): static
    {
        return $this->state(['company_id' => null]);
    }
}
