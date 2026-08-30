<script setup lang="ts">
import CanvasRenderer from '@/components/Renderers/CanvasRenderer.vue';
import FishboneRenderer from '@/components/Renderers/FishboneRenderer.vue';
import FormRenderer from '@/components/Renderers/FormRenderer.vue';
import GuidedRenderer from '@/components/Renderers/GuidedRenderer.vue';
import Matrix2x2Renderer from '@/components/Renderers/Matrix2x2Renderer.vue';
import ScorecardRenderer from '@/components/Renderers/ScorecardRenderer.vue';
import TableRenderer from '@/components/Renderers/TableRenderer.vue';
import TreeRenderer from '@/components/Renderers/TreeRenderer.vue';
import type { FrameworkSchema } from '@/types/workspace';

defineProps<{
    schema: FrameworkSchema;
    data: Record<string, unknown>;
    readonly?: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:data', value: Record<string, unknown>): void;
}>();

const matrixRenderers = ['matrix_2x2', 'strategy_matrix', 'impact_effort'];
const canvasRenderers = ['canvas', 'split_canvas', 'card_grid', 'persona'];
const tableRenderers = ['table', 'journey', 'kanban-lite'];
const scorecardRenderers = ['scorecard', 'questionnaire'];
const treeRenderers = ['tree', 'hierarchy', 'goal_tree'];
const guidedRenderers = ['guided', 'chain', 'cycle', 'flow'];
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
    <ScorecardRenderer
        v-else-if="scorecardRenderers.includes(schema.renderer)"
        :schema="schema"
        :data="data"
        :readonly="readonly"
        @update:data="emit('update:data', $event)"
    />
    <FishboneRenderer
        v-else-if="schema.renderer === 'fishbone'"
        :schema="schema"
        :data="data"
        :readonly="readonly"
        @update:data="emit('update:data', $event)"
    />
    <TreeRenderer
        v-else-if="treeRenderers.includes(schema.renderer)"
        :schema="schema"
        :data="data"
        :readonly="readonly"
        @update:data="emit('update:data', $event)"
    />
    <GuidedRenderer
        v-else-if="guidedRenderers.includes(schema.renderer)"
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
