<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Complaint>
 */
class ComplaintFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $complaints = [
            'Illegal Drugs',
            'Illegal Gambling',
            'Loose/Illegal Possession of Firearms',
            'Violation of Municipal Ord. #24 of 1997',
            'Carnapping',
            'Illegal Fishing',
            'Illegal Logging',
            'Cattle Rustling',
            'Unjust Vexation',
            'Concealing True Name',
            'Vagrancy',
            'Falsification of Public Document',
            'R.A. 9239 (Optical Media Act of 2003)',
            'B.P. 22 (The Anti-bouncing Check Law)',
            'Attempted homicide',
            'Swindling',
            'Scattering',
            'Coercion',
            'Violation of R.A. 7832 (Anti-Electricity Pilferage Law)',
            'Acts of Lasciviousness',
            'Violation of R.A. 8484 (Illegal Possession of Access Service)',
            'Usurpation of Authority',
            'Obstruction of Justice',
            'B.P. 6 (Illegal Possession of Bladed, Pointed, Blunt Weapons)',
            'Slight Illegal Detention',
            'Attempted Rape',
            'Physical Injuries',
            'Threats',
            'Concubinage',
            'RA9208 (Anti-Trafficking in Persons Act of 2003)',
            'Sexual Harassment',
            'Abduction/Kidnapping',
            'Seduction',
            'Incestuos Rape',
            'Harassment'
        ];

        return [
            'title' => fake()->text(10),
            'complainant' => fake()->name(),
            'complainant_address' => fake()->address(),
            'assailant' => fake()->name(),
            'assailant_address' => fake()->address(),
            'type_of_complaint' => $complaints[rand(0, count($complaints) - 1)],
            'incident_location' => fake()->text(10),
            'report_description' => fake()->text(50),
            'action_taken' => fake()->text(10),
            'complaint_photo' => fake()->text(5),
        ];
    }
}
