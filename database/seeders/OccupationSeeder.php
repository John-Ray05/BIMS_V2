<?php

namespace Database\Seeders;

use App\Models\Occupation;
use Illuminate\Database\Seeder;

class OccupationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $occupations = [
            'Fishermen',
            'Laborer',
            'Driver',
            'Helper',
            'Contractual Worker',
            'Vendor',
            'Laundry Service Worker',
            'Welder',
            'Maintenance Personnel',
            'Manicurist',
            'Garbage Collector',
            'Utility Man',
            'Carpenter',
            'Dispatcher',
            'Construction Worker',
            'Electrician',
            'Office Employee',
            'Barangay Official',
            'Teacher',
            'Supervisor',
            'Physician(Doctor)',
            'Dentist',
            'Pharmacist',
            'Medical Technologist',
            'Therapist (Occupational Therapist)',
            'Therapist (Physical Therapist)',
            'Nurse',
            'Civil Engineer',
            'Architect',
            'Mechanical Engineer',
            'Industrial Engineer',
            'Electrical Engineer',
            'Electronics Engineer',
            'Software Developer',
            'Web Developer',
            'IT Support Specialist',
            'Network Administrator',
            'Data Analyst',
            'Information Security Analyst',
            'Accountant',
            'Marketing Specialist',
            'Human Resource Manager',
            'Business Analyst',
            'Financial Analyst',
            'Lawyer',
            'Architect',
            'Librarian',
            'Marine Biologist',
            'Psychologist',
            'Urban Planner',
            'Veterinarian',
            'Store owne',
            'Online seller',
            'Food stall vendor',
            'Freelancer',
            'Call center agent',
            'Sales representative',
            'Customer service representative',
            'Travel agent',
            'Social media manager',
            'Content creator ',
            'Photographer/Videographer',
            'Musician',
            'Artist ',
            'Graphic designer',
            'Police officer',
            'Soldier ',
            'Firefighter',
            'Agricultural worker',
            'Construction worker',
            'Domestic helper/Caregiver',
            'Tour guide',
            'Event staff'
            
        ];

        foreach ($occupations as $occupation) {
            Occupation::create(['name' => $occupation]);
        }
    }
}
