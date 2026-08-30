<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import FrameworkRenderer from '@/components/Renderers/FrameworkRenderer.vue';
import type { FrameworkDocumentPayload } from '@/types/workspace';

defineProps<{
    document: FrameworkDocumentPayload;
    printed_at: string;
}>();

function printPage(): void {
    globalThis.print();
}
</script>

<template>
    <Head :title="`Cetak ${document.title}`" />
    <div class="mx-auto max-w-4xl bg-white p-8 text-black print:p-0">
        <header class="mb-8 border-b pb-4">
            <p class="text-sm text-gray-600">Framework Workspace</p>
            <h1 class="text-3xl font-semibold">{{ document.title }}</h1>
            <p class="mt-1 text-sm">
                {{ document.framework.name }} · {{ document.business.name }} ·
                {{ document.period_label }}
            </p>
            <p class="text-xs text-gray-500">Dicetak {{ printed_at }}</p>
        </header>
        <FrameworkRenderer
            :schema="document.schema ?? { renderer: 'form', sections: [] }"
            :data="document.document_data ?? {}"
            readonly
        />
        <section class="mt-8 grid gap-4 text-sm md:grid-cols-3">
            <div>
                <h2 class="font-medium">Insight</h2>
                <p>{{ document.key_insights || '—' }}</p>
            </div>
            <div>
                <h2 class="font-medium">Keputusan</h2>
                <p>{{ document.decisions || '—' }}</p>
            </div>
            <div>
                <h2 class="font-medium">Aksi berikutnya</h2>
                <p>{{ document.next_actions || '—' }}</p>
            </div>
        </section>
        <button
            type="button"
            class="mt-8 rounded border px-4 py-2 print:hidden"
            @click="printPage"
        >
            Cetak
        </button>
    </div>
</template>
