<?php

namespace App\Enum;

use Filament\Support\Contracts\HasLabel;

enum CaseStatusEnum: string implements HasLabel
{
    case NOUVEAU = 'nouveau';
    case EN_COURS = 'en_cours';
    case TERMINE = 'termine';
    case ARCHIVE = 'archive';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::NOUVEAU => 'Nouveau',
            self::EN_COURS => 'En cours',
            self::TERMINE => 'Terminé',
            self::ARCHIVE => 'Archivé',
        };
    }

    public function getArabicLabel(): string
    {
        return match ($this) {
            self::NOUVEAU => 'جديد',
            self::EN_COURS => 'جاري',
            self::TERMINE => 'منتهي',
            self::ARCHIVE => 'مؤرشف',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::NOUVEAU => '#3b82f6',
            self::EN_COURS => '#f59e0b',
            self::TERMINE => '#10b981',
            self::ARCHIVE => '#6b7280',
        };
    }

    public function getOrder(): int
    {
        return match ($this) {
            self::NOUVEAU => 1,
            self::EN_COURS => 2,
            self::TERMINE => 3,
            self::ARCHIVE => 4,
        };
    }
}
