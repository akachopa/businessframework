<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { create as documentsCreate } from '@/routes/documents';
import { show as frameworkShow } from '@/routes/frameworks';
import { index as templatesIndex } from '@/routes/templates';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Template', href: templatesIndex() },
            { title: 'Detail', href: '#' },
        ],
    },
});

const page = usePage();

defineProps<{
    template: {
        id: number;
        name: string;
        description: string | null;
        template_data: Record<string, unknown>;
        framework: { name: string; slug: string; status: string };
    };
}>();
</script>

<template>
    <Head :title="template.name" />
    <div class="mx-auto max-w-3xl space-y-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">{{ template.name }}</h1>
            <p class="text-muted-foreground text-sm">
                {{ template.framework.name }}
            </p>
            <p class="mt-2">{{ template.description }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <Button as-child variant="outline">
                <Link :href="frameworkShow(template.framework.slug)">
                    Pelajari framework
                </Link>
            </Button>
            <Button
                v-if="
                    page.props.workspace?.currentBusiness &&
                    template.framework.status === 'active'
                "
                as-child
            >
                <Link
                    :href="
                        documentsCreate.url(
                            {
                                business:
                                    page.props.workspace.currentBusiness.slug,
                                framework: template.framework.slug,
                            },
                            { query: { template_id: template.id } },
                        )
                    "
                >
                    Gunakan template
                </Link>
            </Button>
        </div>
        <pre class="overflow-x-auto rounded-xl border p-4 text-xs">{{
            JSON.stringify(template.template_data, null, 2)
        }}</pre>
    </div>
</template>
