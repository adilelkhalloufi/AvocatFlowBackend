<?php

namespace App\Enum;

use Filament\Support\Contracts\HasLabel;

enum CaseTypeEnum: string implements HasLabel
{
    case PENAL = 'penal';
    case CONTRAVENTION = 'contravention';
    case FAMILIALES = 'familiales';
    case IMMOBILIER = 'immobilier';
    case COMMERCIAL = 'commercial';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PENAL => 'Pénal',
            self::CONTRAVENTION => 'Contravention',
            self::FAMILIALES => 'Affaires familiales',
            self::IMMOBILIER => 'Immobilier',
            self::COMMERCIAL => 'Commercial',
        };
    }

    public function getArabicLabel(): string
    {
        return match ($this) {
            self::PENAL => 'جِنَائِي',
            self::CONTRAVENTION => 'جُنْحِي',
            self::FAMILIALES => 'أُسَرِي',
            self::IMMOBILIER => 'عَقَارِي',
            self::COMMERCIAL => 'تِجَارِي',
        };
    }
}
