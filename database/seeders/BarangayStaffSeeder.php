<?php

namespace Database\Seeders;

use App\Models\BarangayStaff;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangayStaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staff = [
            // [
            //     'name' => 'Abraham G. Panelo',
            //     'position' => 'Punong Barangay',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Benjamin D. Refuerzo',
            //     'position' => 'Sangguniang Barangay Member',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Romjoy G. Panelo',
            //     'position' => 'Sangguniang Barangay Member',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Consolacion Y. Rosal',
            //     'position' => 'Sangguniang Barangay Member',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Dante D. Refuerzo',
            //     'position' => 'Sangguniang Barangay Member',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Joseph O. Panelo',
            //     'position' => 'Sangguniang Barangay Member',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Regina Elena O. Dulay',
            //     'position' => 'Sangguniang Barangay Member',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Clinton M. Picar',
            //     'position' => 'Sangguniang Kabataan Chairman',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Jo Ann V. Aloot',
            //     'position' => 'Barangay Secretary',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Gloria D. Albay',
            //     'position' => 'Barangay Treasurer',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Marirose C. Galdonez',
            //     'position' => 'Child Development Worker',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Rossana F. Villanueva',
            //     'position' => 'Barangay Nutrition Scholar',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Elena Y. Picardo',
            //     'position' => 'Barangay Health Worker',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Maribel N. Aloot',
            //     'position' => 'Barangay Health Worker',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Purita D. Layos',
            //     'position' => 'Barangay Health Worker',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Jennifer P. German',
            //     'position' => 'Barangay Service Point Officer',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Revelina E. German',
            //     'position' => 'Barangay Sanitary Inspector',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Angelita P. Doctolero',
            //     'position' => 'Eco Aide',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Estelita P. Rivales',
            //     'position' => 'Eco Aide',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Mario D. Refuerzo',
            //     'position' => 'Chief Tanod',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Georgo B. Carreon',
            //     'position' => 'Barangay Tanod',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Rogelio P. Balanza Sr.',
            //     'position' => 'Barangay Tanod',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Carlito L. Isip',
            //     'position' => 'Barangay Tanod',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Jonathan B. de Castro',
            //     'position' => 'Barangay Tanod',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Ariel M. Refuerzo',
            //     'position' => 'Barangay Tanod',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Jose M. Osis',
            //     'position' => 'Barangay Tanod',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Glyn Kenneth B. Petina',
            //     'position' => 'Barangay Tanod',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Adolfo A. Perez',
            //     'position' => 'Barangay Tanod',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Anselmo L. dela Cruz',
            //     'position' => 'Barangay Tanod',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Rudy C. Castigo',
            //     'position' => 'Barangay Tanod',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ],
            // [
            //     'name' => 'Soleda A. Doctolero',
            //     'position' => 'Barangay Tanod',
            //     'job_description' => fake()->text(50),
            //     'date_hired' => fake()->date()
            // ]
        ];
        foreach ($staff as $record) {
            BarangayStaff::create([
                'full_name' => $record['name'],
                'position' => $record['position'],
                'job_description' => $record['job_description'],
                'date_hired' => $record['date_hired']
            ]);
        }
    }
}
