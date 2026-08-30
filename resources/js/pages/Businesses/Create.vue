<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import BusinessForm from '@/components/Business/BusinessForm.vue';
import { dashboard } from '@/routes';
import { store } from '@/routes/businesses';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Bisnis baru', href: '#' },
        ],
    },
});

defineProps<{
    industries: { id: number; name: string }[];
    businessTypes: { value: string; label: string }[];
    businessStages: { value: string; label: string }[];
}>();
</script>

<template>
    <Head title="Bisnis baru" />
    <div class="space-y-6 p-4 md:p-6">
        <h1 class="text-2xl font-semibold">Bisnis baru</h1>
        <BusinessForm
            :action="store.form()"
            :industries="industries"
            :business-types="businessTypes"
            :business-stages="businessStages"
        />
    </div>
</template>
