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

function isCore(key: string): boolean {
    return ['core_problem', 'problem', 'core'].includes(key);
}

function isEffect(key: string): boolean {
    return key.includes('effect') || key.includes('effect_');
}

const core = props.schema.sections.find((section) => isCore(section.key));
const effects = props.schema.sections.filter((section) =>
    isEffect(section.key),
);
const causes = props.schema.sections.filter(
    (section) => !isCore(section.key) && !isEffect(section.key),
);
</script>

<template>
    <div class="grid gap-4 xl:grid-cols-3">
        <section class="space-y-4">
            <h3 class="text-sm font-semibold tracking-wide uppercase">Efek</h3>
            <div
                v-for="section in effects"
                :key="section.key"
                class="rounded-xl border p-4"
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
        </section>
        <section class="space-y-4">
            <h3 class="text-sm font-semibold tracking-wide uppercase">
                Masalah inti
            </h3>
            <div v-if="core" class="rounded-xl border-2 p-4">
                <Label :for="core.key">{{ core.label }}</Label>
                <Textarea
                    :id="core.key"
                    class="mt-2 min-h-32"
                    :model-value="String(data[core.key] ?? '')"
                    :disabled="readonly"
                    @update:model-value="set(core.key, $event)"
                />
            </div>
        </section>
        <section class="space-y-4">
            <h3 class="text-sm font-semibold tracking-wide uppercase">
                Akar penyebab
            </h3>
            <div
                v-for="section in causes"
                :key="section.key"
                class="rounded-xl border p-4"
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
        </section>
    </div>
</template>
