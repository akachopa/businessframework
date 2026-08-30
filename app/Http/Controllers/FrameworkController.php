<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Framework;
use App\Support\WorkspacePresenter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FrameworkController extends Controller
{
    public function show(Request $request, Framework $framework): Response
    {
        $framework->load([
            'content',
            'questions',
            'examples.sector',
            'examples.framework',
            'templates',
            'aliases',
            'categories',
            'outboundRelationships.targetFramework',
        ]);

        $favorited = Favorite::query()
            ->where('user_id', $request->user()->id)
            ->where('favoritable_type', Framework::class)
            ->where('favoritable_id', $framework->id)
            ->exists();

        return Inertia::render('Frameworks/Show', [
            'framework' => WorkspacePresenter::frameworkDetail($framework, $favorited),
        ]);
    }
}
