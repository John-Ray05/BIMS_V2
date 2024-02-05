<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\FamilySeeder;
use Database\Seeders\PermitSeeder;
use Database\Seeders\SectorSeeder;
use Database\Seeders\ProjectSeeder;
use Database\Seeders\RequestSeeder;
use Database\Seeders\DocumentSeeder;
use Database\Seeders\FacilitySeeder;
use Database\Seeders\ResidentSeeder;
use Database\Seeders\ComplaintSeeder;
use Database\Seeders\HouseholdSeeder;
use Database\Seeders\OccupationSeeder;
use Database\Seeders\CertificateSeeder;
use Database\Seeders\FamilyMemberSeeder;
use Database\Seeders\BarangayStaffSeeder;
use Database\Seeders\MedicalProfileSeeder;
use Database\Seeders\MedicalConditionSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(CertificateSeeder::class);
        $this->call(HouseholdSeeder::class);
        $this->call(SectorSeeder::class);
        $this->call(FamilySeeder::class);
        $this->call(FamilyMemberSeeder::class);
        $this->call(OccupationSeeder::class);
        $this->call(ResidentSeeder::class);
        $this->call(MedicalConditionSeeder::class);
        $this->call(MedicalProfileSeeder::class);
        $this->call(BarangayStaffSeeder::class);
        $this->call(DocumentSeeder::class);
        $this->call(RequestSeeder::class);
        $this->call(ClearanceSeeder::class);
        $this->call(PermitSeeder::class);
        $this->call(ComplaintSeeder::class);
        $this->call(ProjectSeeder::class);
        $this->call(FacilitySeeder::class);
    }
}
