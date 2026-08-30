<script setup lang="ts">
import RepeatableStatementList from '@/components/Renderers/RepeatableStatementList.vue';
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
    <div class="grid gap-4 md:grid-cols-2">
        <div
            v-for="section in schema.sections"
            :key="section.key"
            class="bg-muted/30 min-h-48 rounded-xl border p-4"
        >
            <RepeatableStatementList
                :model-value="asStatements(data[section.key])"
                :label="section.label"
                :readonly="readonly"
                @update:model-value="set(section.key, $event)"
            />
        </div>
    </div>
</template>
