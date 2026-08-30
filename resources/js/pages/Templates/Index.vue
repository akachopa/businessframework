<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import { show as frameworkShow } from '@/routes/frameworks';
import { index as templatesIndex, show } from '@/routes/templates';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Template', href: templatesIndex() },
        ],
    },
});

defineProps<{
    templates: {
        id: number;
        name: string;
        description: string | null;
        framework: { name: string; slug: string; status: string };
    }[];
}>();
</script>

<template>
    <Head title="Template" />
    <div class="space-y-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">Template framework</h1>
            <p class="text-muted-foreground text-sm">
                Mulai dokumen dengan struktur yang sudah disiapkan.
            </p>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <article
                v-for="template in templates"
                :key="template.id"
                class="rounded-xl border p-4"
            >
                <p class="font-medium">{{ template.name }}</p>
                <p class="text-muted-foreground text-sm">
                    {{ template.framework.name }}
                </p>
                <p class="mt-2 text-sm">{{ template.description }}</p>
                <div class="mt-3 flex gap-3 text-sm">
                    <Link
                        class="text-primary underline"
                        :href="show(template.id)"
                    >
                        Lihat
                    </Link>
                    <Link
                        class="text-primary underline"
                        :href="frameworkShow(template.framework.slug)"
                    >
                        Framework
                    </Link>
                </div>
            </article>
        </div>
    </div>
</template>
