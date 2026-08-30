<?php

namespace App\Enums;

enum BusinessType: string
{
    case B2B = 'b2b';
    case B2C = 'b2c';
    case B2G = 'b2g';
    case B2B2C = 'b2b2c';
    case Mixed = 'mixed';

    public function label(): string
    {
        return match ($this) {
            self::B2B => 'B2B',
            self::B2C => 'B2C',
            self::B2G => 'B2G',
            self::B2B2C => 'B2B2C',
            self::Mixed => 'Campuran',
        };
    }
}
