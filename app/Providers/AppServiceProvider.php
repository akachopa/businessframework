<?php

namespace App\Providers;

use App\Events\BusinessCreated;
use App\Events\BusinessUpdated;
use App\Events\FrameworkDocumentArchived;
use App\Events\FrameworkDocumentCompleted;
use App\Events\FrameworkDocumentCreated;
use App\Events\FrameworkImported;
use App\Events\JourneyStarted;
use App\Events\JourneyStepCompleted;
use App\Listeners\LogWorkspaceActivity;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureGates();
        $this->configureEvents();
    }

    protected function configureGates(): void
    {
        Gate::define('accessAdmin', fn (User $user): bool => $user->isPlatformAdmin());
    }

    protected function configureEvents(): void
    {
        Event::listen(BusinessCreated::class, [LogWorkspaceActivity::class, 'handleBusinessCreated']);
        Event::listen(BusinessUpdated::class, [LogWorkspaceActivity::class, 'handleBusinessUpdated']);
        Event::listen(FrameworkDocumentCreated::class, [LogWorkspaceActivity::class, 'handleDocumentCreated']);
        Event::listen(FrameworkDocumentCompleted::class, [LogWorkspaceActivity::class, 'handleDocumentCompleted']);
        Event::listen(FrameworkDocumentArchived::class, [LogWorkspaceActivity::class, 'handleDocumentArchived']);
        Event::listen(FrameworkImported::class, [LogWorkspaceActivity::class, 'handleImported']);
        Event::listen(JourneyStarted::class, [LogWorkspaceActivity::class, 'handleJourneyStarted']);
        Event::listen(JourneyStepCompleted::class, [LogWorkspaceActivity::class, 'handleJourneyStepCompleted']);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
