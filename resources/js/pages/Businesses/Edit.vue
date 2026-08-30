<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import BusinessForm from '@/components/Business/BusinessForm.vue';
import { dashboard } from '@/routes';
import { update } from '@/routes/businesses';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Ubah bisnis', href: '#' },
        ],
    },
});

defineProps<{
    industries: { id: number; name: string }[];
    businessTypes: { value: string; label: string }[];
    businessStages: { value: string; label: string }[];
    business: Record<string, unknown> & { slug: string };
}>();
</script>

<template>
    <Head title="Ubah bisnis" />
    <div class="space-y-6 p-4 md:p-6">
        <h1 class="text-2xl font-semibold">Ubah profil bisnis</h1>
        <BusinessForm
            :action="update.form(business.slug)"
            :industries="industries"
            :business-types="businessTypes"
            :business-stages="businessStages"
            :business="business"
            submit-label="Perbarui"
        />
    </div>
</template>
