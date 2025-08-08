<?php

namespace Database\Seeders;

use App\Enum\CaseStatusEnum;
use App\Models\CaseStatus;
use Illuminate\Database\Seeder;

class CaseStatusSeeder extends Seeder
{
    public function run(): void
    {
        $caseStatuses = [
            [
                'name' => 'Nouveau',
                'name_ar' => 'جديد',
                'color' => '#3b82f6',
                'order' => 1,
                'enum_value' => CaseStatusEnum::NOUVEAU->value,
            ],
            [
                'name' => 'En cours',
                'name_ar' => 'جاري',
                'color' => '#f59e0b',
                'order' => 2,
                'enum_value' => CaseStatusEnum::EN_COURS->value,
            ],
            [
                'name' => 'Terminé',
                'name_ar' => 'منتهي',
                'color' => '#10b981',
                'order' => 3,
                'enum_value' => CaseStatusEnum::TERMINE->value,
            ],
            [
                'name' => 'Archivé',
                'name_ar' => 'مؤرشف',
                'color' => '#6b7280',
                'order' => 4,
                'enum_value' => CaseStatusEnum::ARCHIVE->value,
            ],
        ];

        foreach ($caseStatuses as $status) {
            CaseStatus::updateOrCreate(
                ['enum_value' => $status['enum_value']],
                $status
            );
        }
    }
}
