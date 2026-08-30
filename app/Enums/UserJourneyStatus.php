<?php

namespace App\Enums;

enum UserJourneyStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Abandoned = 'abandoned';
}
