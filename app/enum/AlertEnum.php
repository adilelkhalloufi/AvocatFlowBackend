<?php

namespace App\Enum;

use Filament\Support\Contracts\HasLabel;

enum AlertTypeEnum: string implements HasLabel
{
    case DEADLINE = 'deadline';
    case REMINDER = 'reminder';
    case NOTIFICATION = 'notification';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::DEADLINE => 'Échéance',
            self::REMINDER => 'Rappel',
            self::NOTIFICATION => 'Notification',
        };
    }
}

enum AlertPriorityEnum: string implements HasLabel
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::LOW => 'Faible',
            self::MEDIUM => 'Moyen',
            self::HIGH => 'Élevé',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::LOW => '#10b981',
            self::MEDIUM => '#f59e0b',
            self::HIGH => '#ef4444',
        };
    }
}
