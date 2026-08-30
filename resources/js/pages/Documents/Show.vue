<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import FrameworkRenderer from '@/components/Renderers/FrameworkRenderer.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import {
    archive,
    duplicate,
    edit,
    print as printDocument,
    restore,
    review,
} from '@/routes/documents';
import type { FrameworkDocumentPayload } from '@/types/workspace';

const props = defineProps<{
    document: FrameworkDocumentPayload;
}>();

const params = {
    business: props.document.business.slug,
    document: props.document.uuid,
};
const schema = props.document.schema ?? { renderer: 'form', sections: [] };
</script>

<template>
    <Head :title="document.title" />
    <div class="space-y-6 p-4 md:p-6">
        <div class="flex flex-col gap-3 lg:flex-row lg:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-semibold">{{ document.title }}</h1>
                    <Badge>{{ document.status_label }}</Badge>
                </div>
                <p class="text-muted-foreground text-sm">
                    {{ document.framework.name }} ·
                    {{ document.period_label }}
                </p>
                <p
                    v-if="document.status === 'draft'"
                    class="text-muted-foreground mt-2 text-sm"
                >
                    Dokumen masih draft. Klik Lanjut mengisi untuk mengedit.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <Button v-if="document.status === 'draft'" as-child>
                    <Link :href="edit(params)">Lanjut mengisi</Link>
                </Button>
                <Button
                    v-if="document.status === 'completed'"
                    variant="outline"
                    @click="router.post(review.url(params))"
                >
                    Tandai direview
                </Button>
                <Button
                    v-if="
                        document.status === 'completed' ||
                        document.status === 'reviewed'
                    "
                    variant="outline"
                    @click="router.post(archive.url(params))"
                >
                    Arsipkan
                </Button>
                <Button
                    v-if="document.status === 'archived'"
                    variant="outline"
                    @click="router.post(restore.url(params))"
                >
                    Pulihkan
                </Button>
                <Button
                    variant="outline"
                    @click="router.post(duplicate.url(params))"
                >
                    Duplikat
                </Button>
                <Button as-child variant="outline">
                    <a :href="printDocument.url(params)" target="_blank">
                        Cetak
                    </a>
                </Button>
            </div>
        </div>

        <FrameworkRenderer
            :schema="schema"
            :data="document.document_data ?? {}"
            readonly
        />

        <section class="grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border p-4 text-sm">
                <h2 class="font-medium">Insight</h2>
                <p class="mt-2 whitespace-pre-line">
                    {{ document.key_insights || '—' }}
                </p>
            </div>
            <div class="rounded-xl border p-4 text-sm">
                <h2 class="font-medium">Keputusan</h2>
                <p class="mt-2 whitespace-pre-line">
                    {{ document.decisions || '—' }}
                </p>
            </div>
            <div class="rounded-xl border p-4 text-sm">
                <h2 class="font-medium">Aksi berikutnya</h2>
                <p class="mt-2 whitespace-pre-line">
                    {{ document.next_actions || '—' }}
                </p>
            </div>
        </section>
    </div>
</template>
