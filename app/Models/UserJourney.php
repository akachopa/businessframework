<?php

namespace App\Models;

use App\Enums\UserJourneyStatus;
use Database\Factories\UserJourneyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $business_id
 * @property int $journey_id
 * @property int $current_step
 * @property UserJourneyStatus $status
 * @property-read Journey $journey
 */
#[Fillable([
    'user_id',
    'business_id',
    'journey_id',
    'current_step',
    'status',
    'started_at',
    'completed_at',
])]
class UserJourney extends Model
{
    /** @use HasFactory<UserJourneyFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => UserJourneyStatus::class,
            'current_step' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Business, $this>
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * @return BelongsTo<Journey, $this>
     */
    public function journey(): BelongsTo
    {
        return $this->belongsTo(Journey::class);
    }
}
