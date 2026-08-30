<script setup lang="ts">
import { computed, ref } from 'vue';
import RepeatableStatementList from '@/components/Renderers/RepeatableStatementList.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import type { FrameworkSchema, Statement } from '@/types/workspace';

const props = defineProps<{
    schema: FrameworkSchema;
    data: Record<string, unknown>;
    readonly?: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:data', value: Record<string, unknown>): void;
}>();

const step = ref(0);
const showAll = ref(false);

const current = computed(() => props.schema.sections[step.value] ?? null);

function set(key: string, value: unknown): void {
    emit('update:data', { ...props.data, [key]: value });
}

function asStatements(value: unknown): Statement[] {
    return Array.isArray(value) ? (value as Statement[]) : [];
}

function next(): void {
    if (step.value < props.schema.sections.length - 1) {
        step.value += 1;
    }
}

function previous(): void {
    if (step.value > 0) {
        step.value -= 1;
    }
}
</script>

<template>
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="text-muted-foreground text-sm">
                Langkah {{ step + 1 }} dari {{ schema.sections.length }}
            </p>
            <Button
                type="button"
                size="sm"
                variant="outline"
                @click="showAll = !showAll"
            >
                {{ showAll ? 'Mode panduan' : 'Lihat semua' }}
            </Button>
        </div>
        <ol class="flex flex-wrap gap-2">
            <li v-for="(section, index) in schema.sections" :key="section.key">
                <button
                    type="button"
                    class="rounded-full border px-3 py-1 text-xs"
                    :class="
                        index === step
                            ? 'bg-primary text-primary-foreground'
                            : 'text-muted-foreground'
                    "
                    @click="step = index"
                >
                    {{ index + 1 }}. {{ section.label }}
                </button>
            </li>
        </ol>
        <div class="space-y-6">
            <template
                v-for="(section, index) in schema.sections"
                :key="section.key"
            >
                <div
                    v-if="showAll || index === step"
                    class="relative rounded-xl border p-4"
                >
                    <p
                        v-if="schema.renderer === 'chain'"
                        class="text-muted-foreground mb-3 text-xs"
                    >
                        {{ index === 0 ? 'Mulai dari masalah' : `Karena…` }}
                    </p>
                    <RepeatableStatementList
                        v-if="
                            section.type === 'repeatable_statement' ||
                            section.type === 'repeatable_object'
                        "
                        :model-value="asStatements(data[section.key])"
                        :label="section.label"
                        :readonly="readonly"
                        @update:model-value="set(section.key, $event)"
                    />
                    <div
                        v-else-if="
                            section.type === 'textarea' ||
                            section.type === 'rich_text'
                        "
                        class="space-y-2"
                    >
                        <Label :for="section.key">{{ section.label }}</Label>
                        <Textarea
                            :id="section.key"
                            :model-value="String(data[section.key] ?? '')"
                            :disabled="readonly"
                            @update:model-value="set(section.key, $event)"
                        />
                    </div>
                    <div v-else class="space-y-2">
                        <Label :for="section.key">{{ section.label }}</Label>
                        <Input
                            :id="section.key"
                            :model-value="String(data[section.key] ?? '')"
                            :disabled="readonly"
                            @update:model-value="set(section.key, $event)"
                        />
                    </div>
                </div>
            </template>
        </div>
        <div v-if="!showAll && current" class="flex justify-between">
            <Button
                type="button"
                variant="outline"
                :disabled="step === 0"
                @click="previous"
            >
                Sebelumnya
            </Button>
            <Button
                type="button"
                variant="outline"
                :disabled="step === schema.sections.length - 1"
                @click="next"
            >
                Berikutnya
            </Button>
        </div>
    </div>
</template>
