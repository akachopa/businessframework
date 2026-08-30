<?php

namespace App\Enums;

enum DocumentStatus: string
{
    case Draft = 'draft';
    case Completed = 'completed';
    case Reviewed = 'reviewed';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Completed => 'Selesai',
            self::Reviewed => 'Direview',
            self::Archived => 'Diarsipkan',
        };
    }
}
