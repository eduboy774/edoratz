<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Company> */
class CompanyFactory extends Factory
{
    public function definition(): array
    {
        $word = fake()->unique()->word();

        return [
            'name' => 'Edora '.Str::title($word),
            'slug' => Str::slug($word),
            'tagline' => ['en' => fake()->sentence(3), 'sw' => fake()->sentence(3)],
            'short_description' => ['en' => fake()->sentence(), 'sw' => fake()->sentence()],
            'icon' => 'lucide-store',
            'accent_color' => '#22D3EE',
            'cta_label' => ['en' => 'Contact us', 'sw' => 'Wasiliana nasi'],
        ];
    }

    public function hidden(): static
    {
        return $this->state(['is_active' => false]);
    }

    public function comingSoon(): static
    {
        return $this->state(['is_coming_soon' => true]);
    }
}
