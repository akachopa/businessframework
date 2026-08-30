<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFrameworkDocumentRequest;
use App\Http\Requests\UpdateFrameworkDocumentDataRequest;
use App\Models\Business;
use App\Models\Framework;
use App\Models\FrameworkDocument;
use App\Models\FrameworkExample;
use App\Models\FrameworkTemplate;
use App\Services\ContextSnapshotService;
use App\Services\FrameworkDocumentService;
use App\Services\FrameworkMappingService;
use App\Support\WorkspacePresenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class FrameworkDocumentController extends Controller
{
    public function index(Request $request, Business $business): Response
    {
        Gate::authorize('view', $business);

        $status = $request->string('status')->toString();

        $documents = FrameworkDocument::query()
            ->where('business_id', $business->id)
            ->with(['framework', 'business'])
            ->when($status === 'archived', fn ($query) => $query->onlyTrashed())
            ->when($request->string('q')->toString(), function ($query, string $search): void {
                $query->where('title', 'like', '%'.$search.'%');
            })
            ->when($request->string('framework')->toString(), function ($query, string $slug): void {
                $query->whereHas('framework', fn ($frameworkQuery) => $frameworkQuery->where('slug', $slug));
            })
            ->when($status !== '' && $status !== 'archived', function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->orderByDesc('updated_at')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (FrameworkDocument $document): array => WorkspacePresenter::document($document));

        return Inertia::render('Documents/Index', [
            'business' => ['name' => $business->name, 'slug' => $business->slug],
            'documents' => $documents,
            'filters' => $request->only(['q', 'framework', 'status']),
            'frameworks' => Framework::query()->orderBy('name')->get(['name', 'slug']),
        ]);
    }

    public function create(Request $request, Business $business, Framework $framework): Response
    {
        Gate::authorize('update', $business);
        abort_unless($framework->isActive(), 403, 'Framework masih Coming Soon.');

        $framework->load(['templates', 'examples.sector']);

        return Inertia::render('Documents/Create', [
            'business' => ['name' => $business->name, 'slug' => $business->slug],
            'framework' => [
                'name' => $framework->name,
                'slug' => $framework->slug,
            ],
            'templates' => $framework->templates->map(fn (FrameworkTemplate $template): array => [
                'id' => $template->id,
                'name' => $template->name,
                'description' => $template->description,
            ]),
            'examples' => $framework->examples->map(fn (FrameworkExample $example): array => WorkspacePresenter::example($example)),
            'selectedTemplateId' => $request->integer('template_id') ?: null,
            'selectedExampleId' => $request->integer('example_id') ?: null,
        ]);
    }

    public function store(
        StoreFrameworkDocumentRequest $request,
        Business $business,
        Framework $framework,
        FrameworkDocumentService $documents,
    ): RedirectResponse {
        $template = $request->integer('template_id')
            ? FrameworkTemplate::query()->find($request->integer('template_id'))
            : null;

        $example = $request->integer('example_id')
            ? FrameworkExample::query()->find($request->integer('example_id'))
            : null;

        $attributes = $request->safe()->only(['title', 'purpose', 'period_label', 'period_start', 'period_end', 'tags']);

        if ($example) {
            $attributes['document_data'] = $example->example_data;
        }

        $document = $documents->create(
            $business,
            $framework,
            $request->user(),
            $attributes,
            $example ? null : $template,
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Dokumen framework dibuat.']);

        return to_route('documents.edit', [$business, $document]);
    }

    public function show(Business $business, FrameworkDocument $document): Response
    {
        Gate::authorize('view', $document);
        abort_unless($document->business_id === $business->id, 404);

        $document->load(['framework', 'business', 'frameworkVersion', 'contextSnapshot']);

        return Inertia::render('Documents/Show', [
            'document' => WorkspacePresenter::document($document, true),
        ]);
    }

    public function edit(
        Business $business,
        FrameworkDocument $document,
        ContextSnapshotService $snapshots,
        FrameworkMappingService $mapping,
    ): Response {
        Gate::authorize('update', $document);
        abort_unless($document->business_id === $business->id, 404);

        $document->load(['framework', 'business', 'frameworkVersion', 'contextSnapshot']);

        return Inertia::render('Documents/Edit', [
            'document' => WorkspacePresenter::document($document, true),
            'suggestions' => $snapshots->suggestions($business, $document->frameworkVersion->schema),
            'importSources' => $mapping->importableSources($document->framework, $business->id),
        ]);
    }

    public function updateData(
        UpdateFrameworkDocumentDataRequest $request,
        Business $business,
        FrameworkDocument $document,
        FrameworkDocumentService $documents,
    ): JsonResponse {
        abort_unless($document->business_id === $business->id, 404);

        $updated = $documents->autosave(
            $document,
            $request->validated('document_data'),
            $request->safe()->except(['document_data']),
            $request->user(),
        );

        return response()->json([
            'saved_at' => $updated->updated_at?->toIso8601String(),
            'status' => 'saved',
        ]);
    }

    public function complete(
        Request $request,
        Business $business,
        FrameworkDocument $document,
        FrameworkDocumentService $documents,
    ): RedirectResponse {
        Gate::authorize('complete', $document);
        abort_unless($document->business_id === $business->id, 404);

        try {
            $documents->complete($document, $request->user());
        } catch (InvalidArgumentException $exception) {
            throw ValidationException::withMessages([
                'document' => $exception->getMessage(),
            ]);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Dokumen ditandai selesai.']);

        return back();
    }

    public function review(
        Request $request,
        Business $business,
        FrameworkDocument $document,
        FrameworkDocumentService $documents,
    ): RedirectResponse {
        Gate::authorize('review', $document);
        abort_unless($document->business_id === $business->id, 404);

        $documents->review($document, $request->user());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Dokumen ditandai sudah direview.']);

        return back();
    }

    public function duplicate(
        Request $request,
        Business $business,
        FrameworkDocument $document,
        FrameworkDocumentService $documents,
    ): RedirectResponse {
        Gate::authorize('duplicate', $document);
        abort_unless($document->business_id === $business->id, 404);

        $copy = $documents->duplicate($document, $request->user());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Dokumen diduplikasi.']);

        return to_route('documents.edit', [$business, $copy]);
    }

    public function archive(
        Request $request,
        Business $business,
        FrameworkDocument $document,
        FrameworkDocumentService $documents,
    ): RedirectResponse {
        Gate::authorize('delete', $document);
        abort_unless($document->business_id === $business->id, 404);

        $documents->archive($document, $request->user());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Dokumen diarsipkan.']);

        return to_route('documents.index', $business);
    }

    public function restore(
        Business $business,
        FrameworkDocument $document,
        FrameworkDocumentService $documents,
    ): RedirectResponse {
        Gate::authorize('restore', $document);
        abort_unless($document->business_id === $business->id, 404);

        $documents->restore($document);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Dokumen dipulihkan.']);

        return back();
    }

    public function import(
        Request $request,
        Business $business,
        FrameworkDocument $document,
        FrameworkMappingService $mapping,
    ): RedirectResponse {
        Gate::authorize('update', $document);

        $source = FrameworkDocument::query()
            ->where('business_id', $business->id)
            ->where('uuid', $request->string('source_document_uuid'))
            ->firstOrFail();

        Gate::authorize('view', $source);

        $mapping->import($source, $document, $request->user());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Data berhasil diimpor.']);

        return back();
    }

    public function previewImport(
        Request $request,
        Business $business,
        FrameworkDocument $document,
        FrameworkMappingService $mapping,
    ): JsonResponse {
        Gate::authorize('view', $document);

        $source = FrameworkDocument::query()
            ->where('business_id', $business->id)
            ->where('uuid', $request->string('source_document_uuid'))
            ->firstOrFail();

        return response()->json($mapping->preview($source, $document->framework));
    }
}
