<script setup lang="ts">
import { Head, Form } from '@inertiajs/vue3';
import AdminNav from '@/components/workspace/AdminNav.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { dashboard } from '@/routes';
import { index as adminFrameworks } from '@/routes/admin/frameworks';
import { update } from '@/routes/admin/sectors';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Admin', href: adminFrameworks() },
            { title: 'Sektor', href: '#' },
        ],
    },
});

defineProps<{
    sectors: {
        id: number;
        name: string;
        slug: string;
        description: string | null;
        sort_order: number;
    }[];
}>();
</script>

<template>
    <Head title="Admin sektor" />
    <div class="space-y-6 p-4 md:p-6">
        <AdminNav />
        <h1 class="text-2xl font-semibold">Sektor</h1>
        <Form
            v-for="sector in sectors"
            :key="sector.slug"
            v-bind="update.form(sector.slug)"
            class="grid gap-2 rounded-xl border p-4 md:grid-cols-2"
            v-slot="{ processing }"
        >
            <Input name="name" :default-value="sector.name" />
            <Input
                name="sort_order"
                type="number"
                :default-value="sector.sort_order"
            />
            <Textarea
                name="description"
                class="md:col-span-2"
                :default-value="sector.description ?? ''"
            />
            <Button type="submit" size="sm" :disabled="processing"
                >Simpan</Button
            >
        </Form>
    </div>
</template>
