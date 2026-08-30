<?php

namespace App\Services;

use App\Enums\UserJourneyStatus;
use App\Events\JourneyStarted;
use App\Events\JourneyStepCompleted;
use App\Models\Business;
use App\Models\Journey;
use App\Models\User;
use App\Models\UserJourney;

class JourneyService
{
    public function start(User $user, Business $business, Journey $journey): UserJourney
    {
        $existing = UserJourney::query()
            ->where('user_id', $user->id)
            ->where('business_id', $business->id)
            ->where('journey_id', $journey->id)
            ->where('status', UserJourneyStatus::Active)
            ->first();

        if ($existing) {
            return $existing;
        }

        $userJourney = UserJourney::query()->create([
            'user_id' => $user->id,
            'business_id' => $business->id,
            'journey_id' => $journey->id,
            'current_step' => 1,
            'status' => UserJourneyStatus::Active,
            'started_at' => now(),
        ]);

        JourneyStarted::dispatch($userJourney);

        return $userJourney;
    }

    public function advance(UserJourney $userJourney): UserJourney
    {
        $total = $userJourney->journey->steps()->count();
        $next = $userJourney->current_step + 1;

        if ($next > $total) {
            $userJourney->status = UserJourneyStatus::Completed;
            $userJourney->completed_at = now();
            $userJourney->save();

            JourneyStepCompleted::dispatch($userJourney);

            return $userJourney;
        }

        $userJourney->current_step = $next;
        $userJourney->save();

        JourneyStepCompleted::dispatch($userJourney);

        return $userJourney;
    }
}
