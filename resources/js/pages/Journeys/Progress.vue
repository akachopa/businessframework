<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { create as documentsCreate } from '@/routes/documents';
import { show as frameworkShow } from '@/routes/frameworks';
import { index as journeysIndex } from '@/routes/journeys';
import { advance } from '@/routes/user-journeys';
import type { JourneyPayload } from '@/types/workspace';

const props = defineProps<{
    business: { name: string; slug: string };
    userJourney: {
        id: number;
        current_step: number;
        status: string;
    };
    journey: JourneyPayload;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Journey', href: journeysIndex() },
            { title: 'Progres', href: '#' },
        ],
    },
});

const currentStep = props.journey.steps.find(
    (step) => step.step_no === props.userJourney.current_step,
);

function markDone(): void {
    router.patch(
        advance.url({
            business: props.business.slug,
            userJourney: props.userJourney.id,
        }),
    );
}
</script>

<template>
    <Head :title="journey.name" />
    <div class="mx-auto max-w-3xl space-y-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">{{ journey.name }}</h1>
            <p class="text-muted-foreground text-sm">
                {{ business.name }} · langkah
                {{ userJourney.current_step }} dari {{ journey.steps.length }} ·
                {{ userJourney.status }}
            </p>
        </div>
        <ol class="space-y-3">
            <li
                v-for="step in journey.steps"
                :key="step.step_no"
                class="rounded-xl border p-4"
                :class="
                    step.step_no === userJourney.current_step
                        ? 'border-primary'
                        : ''
                "
            >
                <p class="font-medium">{{ step.step_no }}. {{ step.title }}</p>
                <p class="text-sm">{{ step.instruction }}</p>
                <Link
                    class="text-primary text-sm underline"
                    :href="frameworkShow(step.framework.slug)"
                >
                    {{ step.framework.name }}
                </Link>
            </li>
        </ol>
        <div
            v-if="currentStep && userJourney.status === 'active'"
            class="flex flex-wrap gap-2"
        >
            <Button v-if="currentStep.framework.status === 'active'" as-child>
                <Link
                    :href="
                        documentsCreate({
                            business: business.slug,
                            framework: currentStep.framework.slug,
                        })
                    "
                >
                    Isi {{ currentStep.framework.name }}
                </Link>
            </Button>
            <Button variant="outline" @click="markDone">
                Tandai langkah selesai
            </Button>
        </div>
    </div>
</template>
