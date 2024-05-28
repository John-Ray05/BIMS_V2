<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Resident>
 */
class ResidentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'middle_name' => fake()->text(10),
            'last_name' => fake()->lastName(),
            'extension_name' => fake()->text(10),
            'nickname' => fake()->text(5),
            'birthdate' => fake()->date(),
            'address' => fake()->text(30),
            'birthplace' => fake()->text(20),
            'sex' => fake()->randomElement(['Male', 'Female']),
            'is_voter' => fake()->boolean(),
            'religion' => fake()->text(10),
            'civil_status' => fake()->randomElement(['married', 'single', 'divorced', 'separated', 'widowed']),
            'contact_num' => fake()->phoneNumber(),
            'educational_attainment' => fake()->randomElement(['no_schooling', 'primary', 'secondary', 'high_school', 'vocational', 'associate', 'bachelor', 'master', 'doctorate' ]),
            'health_status' => fake()->text(10),
            'avatar' => fake()->randomNumber(5, true),
            'is_labor_force' => fake()->boolean(),
            'is_unemployed' => fake()->boolean(),
            'is_out_of_school_youth' => fake()->boolean(),
            'is_out_of_school_children' => fake()->boolean(),
            'is_person_with_disability' => fake()->boolean(),
            'is_overseas_filipino_worker' => fake()->boolean(),
            'is_solo_parent' => fake()->boolean(),
            'is_indigenous_people' => fake()->boolean(),
            'household_id' => rand(1, 50),
            'family_member_id' => rand(1, 50), 
            'sector_id' => rand(1, 7)
        ]; 
    }
}
