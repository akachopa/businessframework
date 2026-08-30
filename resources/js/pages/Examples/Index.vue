<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import PaginationLinks from '@/components/workspace/PaginationLinks.vue';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { index as examplesIndex, show } from '@/routes/examples';
import type { Paginated } from '@/types/workspace';

const props = defineProps<{
    examples: Paginated<{
        id: number;
        title: string;
        summary: string | null;
        sector: { name: string; slug: string };
        framework: { name: string; slug: string };
    }>;
    sectors: { name: string; slug: string }[];
    filters: { sector: string; framework: string };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Contoh', href: examplesIndex() },
        ],
    },
});

function filterBySector(slug: string): void {
    router.get(
        examplesIndex.url({
            query: { ...props.filters, sector: slug },
        }),
        {},
        { preserveState: true, replace: true },
    );
}
</script>

<template>
    <Head title="Contoh sektor" />
    <div class="space-y-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">Contoh pengisian</h1>
            <p class="text-muted-foreground text-sm">
                Lihat bagaimana framework diisi pada sektor berbeda.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <Button
                size="sm"
                :variant="filters.sector === '' ? 'default' : 'outline'"
                @click="filterBySector('')"
            >
                Semua
            </Button>
            <Button
                v-for="sector in sectors"
                :key="sector.slug"
                size="sm"
                :variant="
                    filters.sector === sector.slug ? 'default' : 'outline'
                "
                @click="filterBySector(sector.slug)"
            >
                {{ sector.name }}
            </Button>
        </div>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <article
                v-for="example in examples.data"
                :key="example.id"
                class="rounded-xl border p-4"
            >
                <p class="font-medium">{{ example.title }}</p>
                <p class="text-muted-foreground text-sm">
                    {{ example.framework.name }} · {{ example.sector.name }}
                </p>
                <p class="mt-2 text-sm">{{ example.summary }}</p>
                <Link
                    class="text-primary mt-3 inline-block text-sm underline"
                    :href="show(example.id)"
                >
                    Lihat contoh
                </Link>
            </article>
        </div>
        <PaginationLinks :links="examples.links" />
    </div>
</template>
