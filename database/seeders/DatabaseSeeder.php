<?php

namespace Database\Seeders;

use App\enum\ProfilStatus;
use App\enum\UserRole;
use App\Models\Specialitie;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CaseTypeSeeder::class,
            CaseStatusSeeder::class,
            CasePhaseSeeder::class,
            JurisdictionSeeder::class,
            SampleDataSeeder::class,
        ]);
    }
}
