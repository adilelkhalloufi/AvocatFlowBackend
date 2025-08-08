<?php

namespace App\Enum;

use Filament\Support\Contracts\HasLabel;

enum JurisdictionTypeEnum: string implements HasLabel
{
    case IBTIDAIA = 'ibtidaia';
    case ISTINAF = 'istinaf';
    case NAQD = 'naqd';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::IBTIDAIA => 'Tribunal de première instance',
            self::ISTINAF => 'Cour d\'appel',
            self::NAQD => 'Cour de cassation',
        };
    }

    public function getArabicLabel(): string
    {
        return match ($this) {
            self::IBTIDAIA => 'المحكمة الابتدائية',
            self::ISTINAF => 'محكمة الاستئناف',
            self::NAQD => 'محكمة النقض',
        };
    }
}
