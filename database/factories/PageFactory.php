<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Page> */
class PageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(2),
            'title' => ['en' => fake()->sentence(3), 'sw' => fake()->sentence(3)],
            'body' => ['en' => '<p>'.fake()->paragraph().'</p>', 'sw' => '<p>'.fake()->paragraph().'</p>'],
        ];
    }
}
