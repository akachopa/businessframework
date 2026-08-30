<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { edit } from '@/routes/businesses';
import { index as documentsIndex } from '@/routes/documents';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Bisnis', href: '#' },
        ],
    },
});

defineProps<{
    business: {
        name: string;
        slug: string;
        description: string | null;
        completeness: number;
        industry: { name: string } | null;
        context: Record<string, unknown>;
    };
}>();
</script>

<template>
    <Head :title="business.name" />
    <div class="space-y-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold">{{ business.name }}</h1>
                <p class="text-muted-foreground text-sm">
                    {{ business.industry?.name }} · Kelengkapan
                    {{ business.completeness }}%
                </p>
            </div>
            <div class="flex gap-2">
                <Button as-child variant="outline">
                    <Link :href="edit(business.slug)">Ubah</Link>
                </Button>
                <Button as-child>
                    <Link :href="documentsIndex(business.slug)">Dokumen</Link>
                </Button>
            </div>
        </div>
        <p>{{ business.description }}</p>
        <section class="rounded-xl border p-4 text-sm">
            <h2 class="mb-2 font-medium">Konteks saat ini</h2>
            <p>Target: {{ business.context.target_customers }}</p>
            <p>Tantangan: {{ business.context.current_challenges }}</p>
            <p>Tujuan: {{ business.context.current_goals }}</p>
        </section>
    </div>
</template>
