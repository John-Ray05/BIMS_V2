<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Certificate;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Permit>
 */
class CertificateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'certificate_type' => Certificate::TYPE_BARANGAY,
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
