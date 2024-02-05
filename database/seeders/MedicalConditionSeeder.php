<?php

namespace Database\Seeders;

use App\Models\MedicalCondition;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedicalConditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MedicalCondition::factory()->times(50)->create();
    }
}
