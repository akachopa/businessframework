<script setup lang="ts">
import CanvasRenderer from '@/components/Renderers/CanvasRenderer.vue';
import FormRenderer from '@/components/Renderers/FormRenderer.vue';
import Matrix2x2Renderer from '@/components/Renderers/Matrix2x2Renderer.vue';
import TableRenderer from '@/components/Renderers/TableRenderer.vue';
import type { FrameworkSchema } from '@/types/workspace';

const props = defineProps<{
    schema: FrameworkSchema;
    data: Record<string, unknown>;
    readonly?: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:data', value: Record<string, unknown>): void;
}>();

const matrixRenderers = ['matrix_2x2', 'strategy_matrix', 'impact_effort'];
const canvasRenderers = ['canvas', 'split_canvas', 'card_grid'];
const tableRenderers = ['table', 'scorecard', 'journey', 'kanban-lite'];
</script>

<template>
    <Matrix2x2Renderer
        v-if="matrixRenderers.includes(schema.renderer)"
        :schema="schema"
        :data="data"
        :readonly="readonly"
        @update:data="emit('update:data', $event)"
    />
    <CanvasRenderer
        v-else-if="canvasRenderers.includes(schema.renderer)"
        :schema="schema"
        :data="data"
        :readonly="readonly"
        @update:data="emit('update:data', $event)"
    />
    <TableRenderer
        v-else-if="tableRenderers.includes(schema.renderer)"
        :schema="schema"
        :data="data"
        :readonly="readonly"
        @update:data="emit('update:data', $event)"
    />
    <FormRenderer
        v-else
        :schema="schema"
        :data="data"
        :readonly="readonly"
        @update:data="emit('update:data', $event)"
    />
</template>
