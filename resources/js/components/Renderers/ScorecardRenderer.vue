<script setup lang="ts">
import { computed } from 'vue';
import { Label } from '@/components/ui/label';
import type { FrameworkSchema } from '@/types/workspace';

const props = defineProps<{
    schema: FrameworkSchema;
    data: Record<string, unknown>;
    readonly?: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:data', value: Record<string, unknown>): void;
}>();

const dimensions = computed(() =>
    props.schema.sections.filter(
        (section) =>
            section.type === 'questionnaire_dimension' ||
            section.type === 'score' ||
            section.type === 'rating' ||
            section.type === 'number',
    ),
);

const average = computed(() => {
    const values = dimensions.value
        .map((section) => Number(props.data[section.key]))
        .filter((value) => Number.isFinite(value));

    if (values.length === 0) {
        return 0;
    }

    return (
        Math.round(
            (values.reduce((sum, value) => sum + value, 0) / values.length) *
                10,
        ) / 10
    );
});

function set(key: string, value: unknown): void {
    emit('update:data', { ...props.data, [key]: Number(value) });
}

function score(key: string): number {
    const value = Number(props.data[key]);
    return Number.isFinite(value) ? value : 0;
}

function onSlide(key: string, event: Event): void {
    const target = event.target;

    if (target instanceof HTMLInputElement) {
        set(key, target.value);
    }
}
</script>

<template>
    <div class="space-y-6">
        <div class="rounded-xl border p-4">
            <p class="text-muted-foreground text-sm">Rata-rata skor</p>
            <p class="text-3xl font-semibold">{{ average }} / 10</p>
        </div>
        <div class="space-y-5">
            <div
                v-for="section in dimensions"
                :key="section.key"
                class="space-y-2"
            >
                <div class="flex items-center justify-between gap-3">
                    <Label :for="section.key">{{ section.label }}</Label>
                    <span class="text-sm font-medium">{{
                        score(section.key)
                    }}</span>
                </div>
                <input
                    :id="section.key"
                    type="range"
                    min="1"
                    max="10"
                    step="1"
                    class="w-full accent-current"
                    :value="score(section.key) || 5"
                    :disabled="readonly"
                    :aria-label="section.label"
                    @input="onSlide(section.key, $event)"
                />
                <div class="bg-muted h-2 overflow-hidden rounded-full">
                    <div
                        class="bg-primary h-2 rounded-full"
                        :style="{ width: `${score(section.key) * 10}%` }"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
