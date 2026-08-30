<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\FrameworkDocument;
use App\Support\WorkspacePresenter;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class DocumentPrintController extends Controller
{
    public function __invoke(Business $business, FrameworkDocument $document): Response
    {
        Gate::authorize('view', $document);
        abort_unless($document->business_id === $business->id, 404);

        $document->load(['framework', 'business', 'frameworkVersion', 'contextSnapshot']);

        return Inertia::render('Documents/Print', [
            'document' => WorkspacePresenter::document($document, true),
            'printed_at' => now()->toDateTimeString(),
        ]);
    }
}
