<?php

use App\Http\Controllers\Admin\ExampleController as AdminExampleController;
use App\Http\Controllers\Admin\FrameworkContentController as AdminFrameworkContentController;
use App\Http\Controllers\Admin\FrameworkController as AdminFrameworkController;
use App\Http\Controllers\Admin\JourneyController as AdminJourneyController;
use App\Http\Controllers\Admin\SectorController as AdminSectorController;
use App\Http\Controllers\Admin\TemplateController as AdminTemplateController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentPrintController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FrameworkComparisonController;
use App\Http\Controllers\FrameworkController;
use App\Http\Controllers\FrameworkDocumentController;
use App\Http\Controllers\FrameworkExampleController;
use App\Http\Controllers\FrameworkLibraryController;
use App\Http\Controllers\FrameworkTemplateController;
use App\Http\Controllers\JourneyController;
use App\Http\Controllers\OnboardingController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('onboarding', [OnboardingController::class, 'create'])->name('onboarding.create');
    Route::post('onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');

    Route::get('app/frameworks', FrameworkLibraryController::class)->name('frameworks.index');
    Route::get('app/frameworks/{framework}', [FrameworkController::class, 'show'])->name('frameworks.show');

    Route::get('app/examples', [FrameworkExampleController::class, 'index'])->name('examples.index');
    Route::get('app/examples/{example}', [FrameworkExampleController::class, 'show'])->name('examples.show');

    Route::get('app/templates', [FrameworkTemplateController::class, 'index'])->name('templates.index');
    Route::get('app/templates/{template}', [FrameworkTemplateController::class, 'show'])->name('templates.show');

    Route::get('app/journeys', [JourneyController::class, 'index'])->name('journeys.index');
    Route::get('app/journeys/{journey}', [JourneyController::class, 'show'])->name('journeys.show');

    Route::post('app/favorites', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('app/favorites/{framework}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');

    Route::get('app/businesses', [BusinessController::class, 'index'])->name('businesses.index');
    Route::get('app/businesses/create', [BusinessController::class, 'create'])->name('businesses.create');
    Route::post('app/businesses', [BusinessController::class, 'store'])->name('businesses.store');

    Route::prefix('app/businesses/{business}')->group(function () {
        Route::get('/', [BusinessController::class, 'show'])->name('businesses.show');
        Route::get('edit', [BusinessController::class, 'edit'])->name('businesses.edit');
        Route::patch('/', [BusinessController::class, 'update'])->name('businesses.update');
        Route::delete('/', [BusinessController::class, 'destroy'])->name('businesses.destroy');

        Route::get('documents', [FrameworkDocumentController::class, 'index'])->name('documents.index');
        Route::get('frameworks/{framework}/documents/create', [FrameworkDocumentController::class, 'create'])->name('documents.create');
        Route::post('frameworks/{framework}/documents', [FrameworkDocumentController::class, 'store'])->name('documents.store');
        Route::get('documents/{document}', [FrameworkDocumentController::class, 'show'])->name('documents.show');
        Route::get('documents/{document}/edit', [FrameworkDocumentController::class, 'edit'])->name('documents.edit');
        Route::patch('documents/{document}/data', [FrameworkDocumentController::class, 'updateData'])
            ->middleware('throttle:60,1')
            ->name('documents.data');
        Route::post('documents/{document}/complete', [FrameworkDocumentController::class, 'complete'])->name('documents.complete');
        Route::post('documents/{document}/review', [FrameworkDocumentController::class, 'review'])->name('documents.review');
        Route::post('documents/{document}/duplicate', [FrameworkDocumentController::class, 'duplicate'])->name('documents.duplicate');
        Route::post('documents/{document}/archive', [FrameworkDocumentController::class, 'archive'])->name('documents.archive');
        Route::post('documents/{document}/restore', [FrameworkDocumentController::class, 'restore'])->name('documents.restore');
        Route::post('documents/{document}/import', [FrameworkDocumentController::class, 'import'])->name('documents.import');
        Route::get('documents/{document}/import-preview', [FrameworkDocumentController::class, 'previewImport'])->name('documents.import-preview');
        Route::get('documents/{document}/print', DocumentPrintController::class)->name('documents.print');

        Route::get('compare', [FrameworkComparisonController::class, 'create'])->name('compare.create');
        Route::post('compare', [FrameworkComparisonController::class, 'store'])->name('compare.store');
        Route::get('compare/{comparison}', [FrameworkComparisonController::class, 'show'])->name('compare.show');

        Route::post('journeys/{journey}/start', [JourneyController::class, 'start'])->name('journeys.start');
        Route::get('user-journeys/{userJourney}', [JourneyController::class, 'showProgress'])->name('user-journeys.show');
        Route::patch('user-journeys/{userJourney}', [JourneyController::class, 'advance'])->name('user-journeys.advance');
    });

    Route::middleware('platform-admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('frameworks', [AdminFrameworkController::class, 'index'])->name('frameworks.index');
        Route::get('frameworks/{framework}/edit', [AdminFrameworkController::class, 'edit'])->name('frameworks.edit');
        Route::patch('frameworks/{framework}', [AdminFrameworkController::class, 'update'])->name('frameworks.update');
        Route::get('contents', [AdminFrameworkContentController::class, 'index'])->name('contents.index');
        Route::patch('contents/{content}', [AdminFrameworkContentController::class, 'update'])->name('contents.update');
        Route::get('examples', [AdminExampleController::class, 'index'])->name('examples.index');
        Route::post('examples', [AdminExampleController::class, 'store'])->name('examples.store');
        Route::patch('examples/{example}', [AdminExampleController::class, 'update'])->name('examples.update');
        Route::get('templates', [AdminTemplateController::class, 'index'])->name('templates.index');
        Route::patch('templates/{template}', [AdminTemplateController::class, 'update'])->name('templates.update');
        Route::get('journeys', [AdminJourneyController::class, 'index'])->name('journeys.index');
        Route::patch('journeys/{journey}', [AdminJourneyController::class, 'update'])->name('journeys.update');
        Route::get('sectors', [AdminSectorController::class, 'index'])->name('sectors.index');
        Route::patch('sectors/{sector}', [AdminSectorController::class, 'update'])->name('sectors.update');
    });
});

require __DIR__.'/settings.php';
