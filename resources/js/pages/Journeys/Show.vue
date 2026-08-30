<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { create as businessesCreate } from '@/routes/businesses';
import { show as frameworkShow } from '@/routes/frameworks';
import { index as journeysIndex, start } from '@/routes/journeys';
import type { JourneyPayload } from '@/types/workspace';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Journey', href: journeysIndex() },
            { title: 'Detail', href: '#' },
        ],
    },
});

const page = usePage();
const current = page.props.workspace?.currentBusiness;

defineProps<{
    journey: JourneyPayload;
}>();

function startJourney(slug: string): void {
    if (!current) {
        return;
    }

    router.post(
        start.url({
            business: current.slug,
            journey: slug,
        }),
    );
}
</script>

<template>
    <Head :title="journey.name" />
    <div class="mx-auto max-w-3xl space-y-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">{{ journey.name }}</h1>
            <p class="text-muted-foreground text-sm">{{ journey.audience }}</p>
            <p class="mt-2">{{ journey.description }}</p>
        </div>
        <ol class="space-y-3">
            <li
                v-for="step in journey.steps"
                :key="step.step_no"
                class="rounded-xl border p-4"
            >
                <p class="text-muted-foreground text-xs">
                    Langkah {{ step.step_no }}
                    <span v-if="step.optional">(opsional)</span>
                </p>
                <p class="font-medium">{{ step.title }}</p>
                <p class="text-sm">{{ step.instruction }}</p>
                <Link
                    class="text-primary text-sm underline"
                    :href="frameworkShow(step.framework.slug)"
                >
                    {{ step.framework.name }}
                </Link>
            </li>
        </ol>
        <Button v-if="current" @click="startJourney(journey.slug)">
            Mulai journey
        </Button>
        <Button v-else as-child>
            <Link :href="businessesCreate()">Buat profil bisnis dulu</Link>
        </Button>
    </div>
</template>
