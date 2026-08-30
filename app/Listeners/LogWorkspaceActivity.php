<?php

namespace App\Listeners;

use App\Events\BusinessCreated;
use App\Events\BusinessUpdated;
use App\Events\FrameworkDocumentArchived;
use App\Events\FrameworkDocumentCompleted;
use App\Events\FrameworkDocumentCreated;
use App\Events\FrameworkImported;
use App\Events\JourneyStarted;
use App\Events\JourneyStepCompleted;
use App\Services\ActivityLogger;

class LogWorkspaceActivity
{
    public function __construct(private ActivityLogger $logger) {}

    public function handleBusinessCreated(BusinessCreated $event): void
    {
        $this->logger->log('business.created', $event->business->owner, $event->business, $event->business);
    }

    public function handleBusinessUpdated(BusinessUpdated $event): void
    {
        $this->logger->log('business.updated', $event->business->owner, $event->business, $event->business);
    }

    public function handleDocumentCreated(FrameworkDocumentCreated $event): void
    {
        $this->logger->log('document.created', $event->document->creator, $event->document->business, $event->document);
    }

    public function handleDocumentCompleted(FrameworkDocumentCompleted $event): void
    {
        $this->logger->log('document.completed', $event->document->creator, $event->document->business, $event->document);
    }

    public function handleDocumentArchived(FrameworkDocumentArchived $event): void
    {
        $this->logger->log('document.archived', $event->document->creator, $event->document->business, $event->document);
    }

    public function handleImported(FrameworkImported $event): void
    {
        $this->logger->log('document.imported', $event->target->creator, $event->target->business, $event->target, [
            'source_uuid' => $event->source->uuid,
        ]);
    }

    public function handleJourneyStarted(JourneyStarted $event): void
    {
        $this->logger->log('journey.started', $event->userJourney->user, $event->userJourney->business, $event->userJourney);
    }

    public function handleJourneyStepCompleted(JourneyStepCompleted $event): void
    {
        $this->logger->log('journey.step_completed', $event->userJourney->user, $event->userJourney->business, $event->userJourney, [
            'step' => $event->userJourney->current_step,
        ]);
    }
}
