<?php

namespace Database\Seeders;

use App\Models\Sector;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sectors = [
            'Sector 1',
            'Sector 2',
            'Sector 3',
            'Sector 4',
            'Sector 5',
            'Sector 6',
            'Sector 7',
        ];

        foreach ($sectors as $sectors) {
            Sector::create(['number' => $sectors]);
        }
    }
}
