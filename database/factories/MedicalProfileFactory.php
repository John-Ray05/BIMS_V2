<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MedicalProfile>
 */
class MedicalProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'resident_id' => rand(1, 50),
            'medical_condition_id' => rand(1, 50),
            'doctor' => fake()->name(),
            'hospital' => fake()->address(),
            'status' => fake()->randomElement(['under medication', 'healed', 'diagnosed']),
            'year_diagnosed' => fake()->year()
        ];
    }
}
