<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { create, show } from '@/routes/businesses';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Bisnis', href: '#' },
        ],
    },
});

defineProps<{
    businesses: {
        id: number;
        name: string;
        slug: string;
        industry: string | null;
        business_type: string | null;
        updated_at: string | null;
    }[];
}>();
</script>

<template>
    <Head title="Bisnis" />
    <div class="space-y-6 p-4 md:p-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold">Profil bisnis</h1>
            <Button as-child>
                <Link :href="create()">Tambah bisnis</Link>
            </Button>
        </div>
        <p v-if="businesses.length === 0" class="text-muted-foreground">
            Mulai dengan membuat profil bisnis agar framework dapat menggunakan
            konteks bisnis Anda.
        </p>
        <div class="grid gap-3 md:grid-cols-2">
            <Link
                v-for="business in businesses"
                :key="business.slug"
                :href="show(business.slug)"
                class="hover:bg-muted/40 rounded-xl border p-4"
            >
                <p class="font-medium">{{ business.name }}</p>
                <p class="text-muted-foreground text-sm">
                    {{ business.industry }} · {{ business.business_type }}
                </p>
            </Link>
        </div>
    </div>
</template>
