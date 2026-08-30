<?php

namespace App\Enums;

enum FrameworkStatus: string
{
    case Active = 'active';
    case ComingSoon = 'coming_soon';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::ComingSoon => 'Coming Soon',
        };
    }

    public function isUsable(): bool
    {
        return $this === self::Active;
    }
}
