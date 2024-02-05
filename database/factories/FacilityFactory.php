<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'facility_name' => fake()->name(),
            'facility_description' => fake()->text(10),
            'quantity' => fake()->randomDigit(),
            'remarks' => fake()->text(20),
        ];
    }
}
