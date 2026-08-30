<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import BusinessForm from '@/components/Business/BusinessForm.vue';
import { store } from '@/routes/onboarding';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Onboarding', href: '#' },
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
    <Head title="Onboarding" />
    <div class="space-y-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">Buat profil bisnis</h1>
            <p class="text-muted-foreground text-sm">
                Isi data minimum agar framework memakai konteks yang sama.
            </p>
        </div>
        <BusinessForm
            :action="store.form()"
            :industries="industries"
            :business-types="businessTypes"
            :business-stages="businessStages"
            submit-label="Simpan dan lanjut"
        />
    </div>
</template>
