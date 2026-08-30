<script setup lang="ts">
import RepeatableStatementList from '@/components/Renderers/RepeatableStatementList.vue';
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

function set(key: string, value: unknown): void {
    emit('update:data', { ...props.data, [key]: value });
}

function asStatements(value: unknown): Statement[] {
    return Array.isArray(value) ? (value as Statement[]) : [];
}
</script>

<template>
    <div class="space-y-6">
        <div v-for="section in schema.sections" :key="section.key">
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
                v-else-if="section.type === 'questionnaire_dimension'"
                class="space-y-2"
            >
                <Label :for="section.key">{{ section.label }} (1–10)</Label>
                <Input
                    :id="section.key"
                    type="number"
                    min="1"
                    max="10"
                    :model-value="Number(data[section.key] ?? 5)"
                    :disabled="readonly"
                    @update:model-value="set(section.key, Number($event))"
                />
            </div>
            <div
                v-else-if="
                    section.type === 'textarea' || section.type === 'rich_text'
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
    </div>
</template>
