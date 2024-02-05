<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->title(),
            'description' => fake()->text(20),
            'time_start' => fake()->time(),
            'project_start_date' => fake()->date(),
            'image' => fake()->text(10),
            'time_end' => fake()->time(),
            'project_end_date' => fake()->date(),
        ];
    }
}
