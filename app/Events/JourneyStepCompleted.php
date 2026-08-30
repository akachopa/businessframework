<?php

namespace App\Events;

use App\Models\UserJourney;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class JourneyStepCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public UserJourney $userJourney) {}
}
