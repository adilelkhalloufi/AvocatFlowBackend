<?php

namespace Database\Seeders;

use App\Enum\CaseTypeEnum;
use App\Models\CaseType;
use Illuminate\Database\Seeder;

class CaseTypeSeeder extends Seeder
{
    public function run(): void
    {
        $caseTypes = [
            [
                'name' => 'Pénal',
                'name_ar' => 'جِنَائِي',
                'description' => 'Affaires criminelles et pénales',
                'enum_value' => CaseTypeEnum::PENAL->value,
            ],
            [
                'name' => 'Contravention',
                'name_ar' => 'جُنْحِي',
                'description' => 'Infractions mineures',
                'enum_value' => CaseTypeEnum::CONTRAVENTION->value,
            ],
            [
                'name' => 'Affaires familiales',
                'name_ar' => 'أُسَرِي',
                'description' => 'Droit de la famille',
                'enum_value' => CaseTypeEnum::FAMILIALES->value,
            ],
            [
                'name' => 'Immobilier',
                'name_ar' => 'عَقَارِي',
                'description' => 'Droit immobilier',
                'enum_value' => CaseTypeEnum::IMMOBILIER->value,
            ],
            [
                'name' => 'Commercial',
                'name_ar' => 'تِجَارِي',
                'description' => 'Droit commercial',
                'enum_value' => CaseTypeEnum::COMMERCIAL->value,
            ],
        ];

        foreach ($caseTypes as $caseType) {
            CaseType::updateOrCreate(
                ['enum_value' => $caseType['enum_value']],
                $caseType
            );
        }
    }
}
