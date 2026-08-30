<?php

namespace App\Support;

use App\Models\Framework;
use App\Models\FrameworkDocument;
use App\Models\FrameworkExample;
use App\Models\FrameworkRelationship;
use App\Models\Journey;
use App\Services\FrameworkSchemaService;

class WorkspacePresenter
{
    /**
     * @return array<string, mixed>
     */
    public static function frameworkCard(Framework $framework, bool $favorited = false): array
    {
        return [
            'id' => $framework->id,
            'uuid' => $framework->uuid,
            'name' => $framework->name,
            'slug' => $framework->slug,
            'short_description' => $framework->short_description,
            'status' => $framework->status->value,
            'status_label' => $framework->status->label(),
            'difficulty' => $framework->difficulty->value,
            'difficulty_label' => $framework->difficulty->label(),
            'estimated_minutes' => $framework->estimated_minutes,
            'renderer' => $framework->renderer,
            'icon' => $framework->icon,
            'is_featured' => $framework->is_featured,
            'is_active' => $framework->isActive(),
            'is_favorited' => $favorited,
            'categories' => $framework->categories->map(fn ($category): array => [
                'name' => $category->name,
                'slug' => $category->slug,
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function frameworkDetail(Framework $framework, bool $favorited = false): array
    {
        $content = $framework->content;

        return [
            ...self::frameworkCard($framework, $favorited),
            'overview' => $content?->overview,
            'problems_solved' => $content?->problems_solved,
            'when_to_use' => $content?->when_to_use,
            'when_not_to_use' => $content?->when_not_to_use,
            'instructions' => $content?->instructions,
            'concepts' => data_get($content, 'concepts', []),
            'mistakes' => $content?->mistakes,
            'tips' => $content?->tips,
            'limitations' => $content?->limitations,
            'use_cases' => data_get($content, 'use_cases', []),
            'questions' => $framework->questions->map(fn ($question): array => [
                'section_key' => $question->section_key,
                'question' => $question->question,
                'help_text' => $question->help_text,
            ])->all(),
            'examples' => $framework->examples->map(fn (FrameworkExample $example): array => self::example($example))->all(),
            'templates' => $framework->templates->map(fn ($template): array => [
                'id' => $template->id,
                'name' => $template->name,
                'description' => $template->description,
            ])->all(),
            'related' => $framework->outboundRelationships->map(fn (FrameworkRelationship $relationship): array => [
                'type' => $relationship->relationship_type->value,
                'explanation' => $relationship->explanation,
                'framework' => $relationship->targetFramework ? [
                    'name' => $relationship->targetFramework->name,
                    'slug' => $relationship->targetFramework->slug,
                    'status' => $relationship->targetFramework->status->value,
                ] : null,
            ])->all(),
            'aliases' => $framework->aliases->pluck('alias')->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function document(FrameworkDocument $document, bool $withData = false): array
    {
        $payload = [
            'id' => $document->id,
            'uuid' => $document->uuid,
            'title' => $document->title,
            'purpose' => $document->purpose,
            'period_label' => $document->period_label,
            'period_start' => $document->period_start?->toDateString(),
            'period_end' => $document->period_end?->toDateString(),
            'status' => $document->status->value,
            'status_label' => $document->status->label(),
            'tags' => $document->tags ?? [],
            'notes' => $document->notes,
            'key_insights' => $document->key_insights,
            'decisions' => $document->decisions,
            'next_actions' => $document->next_actions,
            'updated_at' => $document->updated_at?->toIso8601String(),
            'completed_at' => $document->completed_at?->toIso8601String(),
            'framework' => [
                'name' => $document->framework->name,
                'slug' => $document->framework->slug,
                'renderer' => $document->framework->renderer,
            ],
            'business' => [
                'name' => $document->business->name,
                'slug' => $document->business->slug,
            ],
        ];

        if ($withData) {
            $schema = $document->frameworkVersion->schema;
            $payload['document_data'] = $document->document_data ?? [];
            $payload['calculated_data'] = $document->calculated_data ?? [];
            $payload['schema'] = $schema;
            $payload['completion'] = app(FrameworkSchemaService::class)->completion($schema, $document->document_data ?? []);
            $payload['context_snapshot'] = $document->contextSnapshot?->context_data;
        }

        return $payload;
    }

    /**
     * @return array<string, mixed>
     */
    public static function example(FrameworkExample $example): array
    {
        return [
            'id' => $example->id,
            'title' => $example->title,
            'summary' => $example->summary,
            'business_profile' => $example->business_profile,
            'is_featured' => $example->is_featured,
            'sector' => [
                'name' => $example->sector->name,
                'slug' => $example->sector->slug,
            ],
            'framework' => [
                'name' => $example->framework->name,
                'slug' => $example->framework->slug,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function journey(Journey $journey): array
    {
        return [
            'id' => $journey->id,
            'name' => $journey->name,
            'slug' => $journey->slug,
            'description' => $journey->description,
            'audience' => $journey->audience,
            'steps' => $journey->steps->map(fn ($step): array => [
                'step_no' => $step->step_no,
                'title' => $step->title,
                'instruction' => $step->instruction,
                'optional' => $step->optional,
                'framework' => [
                    'name' => $step->framework->name,
                    'slug' => $step->framework->slug,
                    'status' => $step->framework->status->value,
                ],
            ])->all(),
        ];
    }
}
