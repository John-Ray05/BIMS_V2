<?php

namespace Database\Seeders;

use App\Models\MedicalProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedicalProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MedicalProfile::factory()->times(50)->create();
    }
}
