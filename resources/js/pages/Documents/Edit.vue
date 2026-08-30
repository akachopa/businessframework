<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DocumentEditor from '@/components/workspace/DocumentEditor.vue';
import { dashboard } from '@/routes';
import type {
    ContextSuggestion,
    FrameworkDocumentPayload,
    ImportSource,
} from '@/types/workspace';

defineProps<{
    document: FrameworkDocumentPayload;
    suggestions: ContextSuggestion[];
    importSources: ImportSource[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Dokumen', href: '#' },
            { title: 'Editor', href: '#' },
        ],
    },
});
</script>

<template>
    <Head :title="document.title" />
    <div class="space-y-6 p-4 md:p-6">
        <DocumentEditor
            :document="document"
            :suggestions="suggestions"
            :import-sources="importSources"
        />
    </div>
</template>
