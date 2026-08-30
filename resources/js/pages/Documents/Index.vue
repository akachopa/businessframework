<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import PaginationLinks from '@/components/workspace/PaginationLinks.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { dashboard } from '@/routes';
import { show as businessesShow } from '@/routes/businesses';
import { create as compareCreate } from '@/routes/compare';
import { edit, index as documentsIndex, show } from '@/routes/documents';
import type { FrameworkDocumentPayload, Paginated } from '@/types/workspace';

const props = defineProps<{
    business: { name: string; slug: string };
    documents: Paginated<FrameworkDocumentPayload>;
    filters: { q: string; framework: string; status: string };
    frameworks: { name: string; slug: string }[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Dokumen', href: documentsIndex(props.business.slug) },
        ],
    },
});

function applyFilters(event: Event): void {
    const form = event.target as HTMLFormElement;
    const data = new FormData(form);

    router.get(
        documentsIndex.url(props.business.slug, {
            query: {
                q: String(data.get('q') ?? ''),
                framework: String(data.get('framework') ?? ''),
                status: String(data.get('status') ?? ''),
            },
        }),
        {},
        { preserveState: true, replace: true },
    );
}
</script>

<template>
    <Head title="Dokumen" />
    <div class="space-y-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold">Dokumen framework</h1>
                <p class="text-muted-foreground text-sm">{{ business.name }}</p>
            </div>
            <div class="flex gap-2">
                <Button as-child variant="outline">
                    <Link :href="compareCreate(business.slug)">
                        Bandingkan
                    </Link>
                </Button>
                <Button as-child variant="outline">
                    <Link :href="businessesShow(business.slug)">Profil</Link>
                </Button>
            </div>
        </div>

        <form class="grid gap-2 md:grid-cols-4" @submit.prevent="applyFilters">
            <Input
                name="q"
                :default-value="filters.q"
                placeholder="Cari judul"
            />
            <select
                name="framework"
                class="border-input h-9 rounded-md border bg-transparent px-3 text-sm"
                :value="filters.framework"
            >
                <option value="">Semua framework</option>
                <option
                    v-for="framework in frameworks"
                    :key="framework.slug"
                    :value="framework.slug"
                >
                    {{ framework.name }}
                </option>
            </select>
            <select
                name="status"
                class="border-input h-9 rounded-md border bg-transparent px-3 text-sm"
                :value="filters.status"
            >
                <option value="">Semua status</option>
                <option value="draft">Draft</option>
                <option value="completed">Selesai</option>
                <option value="reviewed">Direview</option>
                <option value="archived">Diarsipkan</option>
            </select>
            <Button type="submit" variant="outline">Filter</Button>
        </form>

        <p v-if="documents.data.length === 0" class="text-muted-foreground">
            Belum ada dokumen. Pilih framework lalu mulai mengisi.
        </p>

        <div class="grid gap-3">
            <Link
                v-for="document in documents.data"
                :key="document.uuid"
                :href="
                    document.status === 'draft'
                        ? edit({
                              business: business.slug,
                              document: document.uuid,
                          })
                        : show({
                              business: business.slug,
                              document: document.uuid,
                          })
                "
                class="hover:bg-muted/40 rounded-xl border p-4"
            >
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-medium">{{ document.title }}</p>
                        <p class="text-muted-foreground text-sm">
                            {{ document.framework.name }} ·
                            {{ document.period_label || 'Tanpa periode' }}
                        </p>
                    </div>
                    <Badge variant="outline">{{ document.status_label }}</Badge>
                </div>
            </Link>
        </div>

        <PaginationLinks :links="documents.links" />
    </div>
</template>
