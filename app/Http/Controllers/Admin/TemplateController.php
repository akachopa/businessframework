<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FrameworkTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TemplateController extends Controller
{
    public function index(): Response
    {
        $templates = FrameworkTemplate::query()
            ->with('framework:id,name,slug')
            ->orderBy('name')
            ->paginate(30);

        return Inertia::render('Admin/Templates/Index', [
            'templates' => $templates,
        ]);
    }

    public function update(Request $request, FrameworkTemplate $template): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'template_data' => ['required'],
        ]);

        $templateData = $data['template_data'];

        if (is_string($templateData)) {
            $decoded = json_decode($templateData, true);
            abort_unless(is_array($decoded), 422, 'template_data harus JSON valid.');
            $templateData = $decoded;
        }

        abort_unless(is_array($templateData), 422);

        $template->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'template_data' => $templateData,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Template diperbarui.']);

        return back();
    }
}
