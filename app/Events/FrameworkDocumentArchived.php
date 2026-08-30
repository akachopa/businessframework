<?php

namespace App\Events;

use App\Models\FrameworkDocument;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FrameworkDocumentArchived
{
    use Dispatchable, SerializesModels;

    public function __construct(public FrameworkDocument $document) {}
}
