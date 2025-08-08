<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\LegalCase;
use App\Models\User;
use App\Models\CaseType;
use App\Models\CaseStatus;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create a sample admin user
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@avocat.ma',
            'password' => bcrypt('password123'),
            'phone' => '+212 6 12 34 56 78',
            'role' => 1, // Admin role
            'profil' => 'Administrateur',
        ]);

        // Create sample clients
        $clients = Client::factory(10)->create();

        // Get case types and statuses
        $caseTypes = CaseType::all();
        $caseStatuses = CaseStatus::all();
        $nouveauStatus = $caseStatuses->where('enum_value', 'nouveau')->first();

        // Create sample legal cases
        foreach ($clients as $client) {
            // Each client gets 1-3 cases
            $numCases = rand(1, 3);
            
            for ($i = 0; $i < $numCases; $i++) {
                $caseType = $caseTypes->random();
                $deadline = rand(0, 100) < 30 ? now()->addDays(rand(1, 30)) : null; // 30% have deadlines
                
                LegalCase::create([
                    'title' => 'Affaire ' . $caseType->name . ' - ' . $client->full_name,
                    'description' => 'Description détaillée de l\'affaire concernant ' . strtolower($caseType->name),
                    'client_id' => $client->id,
                    'case_type_id' => $caseType->id,
                    'case_status_id' => $nouveauStatus->id,
                    'user_id' => $admin->id,
                    'deadline_date' => $deadline,
                    'court' => rand(0, 100) < 50 ? 'Tribunal de première instance de Casablanca' : null,
                    'opposing_party' => rand(0, 100) < 60 ? 'Partie adverse ' . rand(1, 100) : null,
                    'is_client_defendant' => $client->is_defendant,
                ]);
            }
        }
    }
}
