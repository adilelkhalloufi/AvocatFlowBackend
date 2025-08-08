<?php

namespace Database\Seeders;

use App\Models\CasePhase;
use Illuminate\Database\Seeder;

class CasePhaseSeeder extends Seeder
{
    public function run(): void
    {
        $phases = [
            [
                'name' => 'Consultation initiale',
                'name_ar' => 'استشارة أولية',
                'description' => 'Premier contact et évaluation du dossier',
                'order' => 1,
                'is_required' => true,
            ],
            [
                'name' => 'Collecte des documents',
                'name_ar' => 'جمع الوثائق',
                'description' => 'Rassemblement de tous les documents nécessaires',
                'order' => 2,
                'is_required' => true,
            ],
            [
                'name' => 'Préparation du dossier',
                'name_ar' => 'إعداد الملف',
                'description' => 'Préparation et organisation du dossier juridique',
                'order' => 3,
                'is_required' => true,
            ],
            [
                'name' => 'Dépôt de la plainte',
                'name_ar' => 'تقديم الشكوى',
                'description' => 'Dépôt officiel de la plainte ou requête',
                'order' => 4,
                'is_required' => false,
            ],
            [
                'name' => 'Audiences',
                'name_ar' => 'الجلسات',
                'description' => 'Présence aux audiences du tribunal',
                'order' => 5,
                'is_required' => false,
            ],
            [
                'name' => 'Suivi du jugement',
                'name_ar' => 'متابعة الحكم',
                'description' => 'Suivi de l\'exécution du jugement',
                'order' => 6,
                'is_required' => false,
            ],
        ];

        foreach ($phases as $phase) {
            CasePhase::updateOrCreate(
                ['name' => $phase['name']],
                $phase
            );
        }
    }
}
