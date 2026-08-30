<?php

namespace App\Events;

use App\Models\Business;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BusinessUpdated
{
    use Dispatchable, SerializesModels;

    public function __construct(public Business $business) {}
}
