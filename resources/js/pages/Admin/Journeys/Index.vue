<script setup lang="ts">
import { Head, Form } from '@inertiajs/vue3';
import AdminNav from '@/components/workspace/AdminNav.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { dashboard } from '@/routes';
import { index as adminFrameworks } from '@/routes/admin/frameworks';
import { update } from '@/routes/admin/journeys';
import type { JourneyPayload } from '@/types/workspace';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Admin', href: adminFrameworks() },
            { title: 'Journey', href: '#' },
        ],
    },
});

defineProps<{
    journeys: (JourneyPayload & { status: string })[];
}>();
</script>

<template>
    <Head title="Admin journey" />
    <div class="space-y-6 p-4 md:p-6">
        <AdminNav />
        <h1 class="text-2xl font-semibold">Journey</h1>
        <Form
            v-for="journey in journeys"
            :key="journey.slug"
            v-bind="update.form(journey.slug)"
            class="space-y-2 rounded-xl border p-4"
            v-slot="{ processing }"
        >
            <Input name="name" :default-value="journey.name" />
            <Textarea
                name="description"
                :default-value="journey.description ?? ''"
            />
            <select
                name="status"
                class="border-input h-9 rounded-md border bg-transparent px-3 text-sm"
                :value="journey.status"
            >
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>
            <Button type="submit" size="sm" :disabled="processing"
                >Simpan</Button
            >
        </Form>
    </div>
</template>
