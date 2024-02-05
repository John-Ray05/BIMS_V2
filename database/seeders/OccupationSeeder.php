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
            'Overseas Worker',
            'Office Employee',
            'Barangay Official',
            'Teacher',
            'Supervisor',
        ];

        foreach ($occupations as $occupation) {
            Occupation::create(['name' => $occupation]);
        }
    }
}
