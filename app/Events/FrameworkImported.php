<?php

namespace App\Events;

use App\Models\FrameworkDocument;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FrameworkImported
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public FrameworkDocument $source,
        public FrameworkDocument $target,
    ) {}
}
