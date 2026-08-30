<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import { index as journeysIndex, show } from '@/routes/journeys';
import type { JourneyPayload } from '@/types/workspace';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Journey', href: journeysIndex() },
        ],
    },
});

defineProps<{
    journeys: JourneyPayload[];
}>();
</script>

<template>
    <Head title="Guided Journey" />
    <div class="space-y-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">Guided Journey</h1>
            <p class="text-muted-foreground text-sm">
                Urutan framework untuk pengguna yang belum tahu harus mulai dari
                mana.
            </p>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <Link
                v-for="journey in journeys"
                :key="journey.slug"
                :href="show(journey.slug)"
                class="hover:bg-muted/40 rounded-xl border p-4"
            >
                <p class="font-medium">{{ journey.name }}</p>
                <p class="text-muted-foreground text-sm">
                    {{ journey.audience }}
                </p>
                <p class="mt-2 text-sm">{{ journey.description }}</p>
                <p class="text-muted-foreground mt-2 text-xs">
                    {{ journey.steps.length }} langkah
                </p>
            </Link>
        </div>
    </div>
</template>
