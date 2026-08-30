<script setup lang="ts">
import RepeatableStatementList from '@/components/Renderers/RepeatableStatementList.vue';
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

function set(key: string, value: unknown): void {
    emit('update:data', { ...props.data, [key]: value });
}

function asStatements(value: unknown): Statement[] {
    return Array.isArray(value) ? (value as Statement[]) : [];
}

const problem = props.schema.sections.find(
    (section) =>
        section.type === 'textarea' ||
        section.key === 'problem' ||
        section.key === 'core_problem',
);
const bones = props.schema.sections.filter(
    (section) => section.key !== problem?.key,
);
</script>

<template>
    <div class="space-y-6">
        <div v-if="problem" class="rounded-xl border-2 p-4">
            <Label :for="problem.key">{{ problem.label }}</Label>
            <Textarea
                :id="problem.key"
                class="mt-2"
                :model-value="String(data[problem.key] ?? '')"
                :disabled="readonly"
                @update:model-value="set(problem.key, $event)"
            />
        </div>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <div
                v-for="section in bones"
                :key="section.key"
                class="bg-muted/20 rounded-xl border p-4"
            >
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
                <div v-else class="space-y-2">
                    <Label :for="section.key">{{ section.label }}</Label>
                    <Textarea
                        :id="section.key"
                        :model-value="String(data[section.key] ?? '')"
                        :disabled="readonly"
                        @update:model-value="set(section.key, $event)"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
