<?php

namespace App\Enums;

enum BusinessStage: string
{
    case Idea = 'idea';
    case Early = 'early';
    case Growth = 'growth';
    case Mature = 'mature';
    case Transformation = 'transformation';

    public function label(): string
    {
        return match ($this) {
            self::Idea => 'Ide',
            self::Early => 'Awal',
            self::Growth => 'Bertumbuh',
            self::Mature => 'Matang',
            self::Transformation => 'Transformasi',
        };
    }
}
