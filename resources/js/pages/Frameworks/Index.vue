<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { dashboard } from '@/routes';
import { index as frameworksIndex, show } from '@/routes/frameworks';
import type { FrameworkCard } from '@/types/workspace';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Framework', href: frameworksIndex() },
        ],
    },
});

const props = defineProps<{
    frameworks: FrameworkCard[];
    categories: { name: string; slug: string }[];
    filters: { q: string; category: string; status: string };
}>();

function search(event: Event): void {
    const value = (event.target as HTMLInputElement).value;
    router.get(
        frameworksIndex.url({
            query: { ...props.filters, q: value },
        }),
        {},
        { preserveState: true, replace: true },
    );
}
</script>

<template>
    <Head title="Framework Library" />
    <div class="space-y-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">Jelajahi framework</h1>
            <p class="text-muted-foreground text-sm">
                25 tools aktif, sisanya Coming Soon.
            </p>
        </div>
        <Input
            :default-value="filters.q"
            placeholder="Cari: sales turun, SWOT, OKR..."
            @change="search"
        />
        <div class="flex flex-wrap gap-2">
            <Button
                as-child
                size="sm"
                :variant="filters.status === '' ? 'default' : 'outline'"
            >
                <Link :href="frameworksIndex()">Semua</Link>
            </Button>
            <Button
                as-child
                size="sm"
                :variant="filters.status === 'active' ? 'default' : 'outline'"
            >
                <Link
                    :href="frameworksIndex.url({ query: { status: 'active' } })"
                >
                    Aktif
                </Link>
            </Button>
            <Button
                as-child
                size="sm"
                :variant="
                    filters.status === 'coming_soon' ? 'default' : 'outline'
                "
            >
                <Link
                    :href="
                        frameworksIndex.url({
                            query: { status: 'coming_soon' },
                        })
                    "
                >
                    Coming Soon
                </Link>
            </Button>
        </div>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <article
                v-for="framework in frameworks"
                :key="framework.slug"
                class="flex flex-col gap-3 rounded-xl border p-4"
            >
                <div class="flex items-start justify-between gap-2">
                    <h2 class="font-medium">{{ framework.name }}</h2>
                    <Badge
                        :variant="framework.is_active ? 'default' : 'secondary'"
                    >
                        {{ framework.status_label }}
                    </Badge>
                </div>
                <p class="text-muted-foreground text-sm">
                    {{ framework.short_description }}
                </p>
                <p class="text-muted-foreground text-xs">
                    {{
                        framework.categories.map((item) => item.name).join(', ')
                    }}
                    · {{ framework.estimated_minutes }} menit
                </p>
                <div class="mt-auto flex gap-2">
                    <Button as-child size="sm" variant="outline">
                        <Link :href="show(framework.slug)">Pelajari</Link>
                    </Button>
                    <Button v-if="framework.is_active" as-child size="sm">
                        <Link :href="show(framework.slug)">Gunakan</Link>
                    </Button>
                </div>
            </article>
        </div>
    </div>
</template>
