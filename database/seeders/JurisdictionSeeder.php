<?php

namespace Database\Seeders;

use App\Enum\JurisdictionTypeEnum;
use App\Models\Jurisdiction;
use Illuminate\Database\Seeder;

class JurisdictionSeeder extends Seeder
{
    public function run(): void
    {
        $jurisdictions = [
            [
                'name' => 'Tribunal de première instance',
                'name_ar' => 'المحكمة الابتدائية',
                'type' => JurisdictionTypeEnum::IBTIDAIA->value,
            ],
            [
                'name' => 'Cour d\'appel',
                'name_ar' => 'محكمة الاستئناف',
                'type' => JurisdictionTypeEnum::ISTINAF->value,
            ],
            [
                'name' => 'Cour de cassation',
                'name_ar' => 'محكمة النقض',
                'type' => JurisdictionTypeEnum::NAQD->value,
            ],
        ];

        foreach ($jurisdictions as $jurisdiction) {
            Jurisdiction::updateOrCreate(
                ['type' => $jurisdiction['type']],
                $jurisdiction
            );
        }
    }
}
