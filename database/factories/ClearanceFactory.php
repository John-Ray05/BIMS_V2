<?php

namespace Database\Factories;

use App\Models\Clearance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Clearance>
 */
class ClearanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'clearance_type' => Clearance::TYPE_BARANGAY,
            'purpose' => fake()->text(5),
            'requestor_name' => fake()->name('male'),
            'resident_id' => rand(1, 50),
            'requested_at' => fake()->date(),
            'requested_by' => rand(1, 50),
            'file_location' => fake()->url(),
            'approved_at' => fake()->date(),
            'approved_by' => rand(1, 50),
            'years_of_residency' => rand(1, 50)
        ];
    }
}
