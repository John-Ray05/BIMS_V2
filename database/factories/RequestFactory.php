<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Request>
 */
class RequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'request_status' => fake()->randomElement(['approved', 'rejected']),
            'requested_by' => fake()->name(),
            'purpose' => fake()->text(5),
            'date_requested' => fake()->date(),
            'is_approved' => fake()->boolean(),
            'date_approved' => fake()->date(),
            'approved_by' => fake()->name(),
        ];
    }
}
