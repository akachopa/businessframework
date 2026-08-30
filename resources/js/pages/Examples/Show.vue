<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import FrameworkRenderer from '@/components/Renderers/FrameworkRenderer.vue';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { create as documentsCreate } from '@/routes/documents';
import { index as examplesIndex } from '@/routes/examples';
import { show as frameworkShow } from '@/routes/frameworks';
import type { FrameworkSchema } from '@/types/workspace';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Contoh', href: examplesIndex() },
            { title: 'Detail', href: '#' },
        ],
    },
});

const page = usePage();

defineProps<{
    example: {
        id: number;
        title: string;
        summary: string | null;
        business_profile: Record<string, unknown> | null;
        example_data: Record<string, unknown>;
        schema: FrameworkSchema | null;
        sector: { name: string; slug: string };
        framework: { name: string; slug: string };
    };
}>();
</script>

<template>
    <Head :title="example.title" />
    <div class="mx-auto max-w-4xl space-y-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">{{ example.title }}</h1>
            <p class="text-muted-foreground text-sm">
                {{ example.framework.name }} · {{ example.sector.name }}
            </p>
            <p class="mt-2">{{ example.summary }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <Button as-child variant="outline">
                <Link :href="frameworkShow(example.framework.slug)">
                    Pelajari framework
                </Link>
            </Button>
            <Button v-if="page.props.workspace?.currentBusiness" as-child>
                <Link
                    :href="
                        documentsCreate.url(
                            {
                                business:
                                    page.props.workspace.currentBusiness.slug,
                                framework: example.framework.slug,
                            },
                            { query: { example_id: example.id } },
                        )
                    "
                >
                    Gunakan di bisnis saya
                </Link>
            </Button>
        </div>
        <FrameworkRenderer
            v-if="example.schema"
            :schema="example.schema"
            :data="example.example_data ?? {}"
            readonly
        />
    </div>
</template>
