<script setup lang="ts">
import { Head, Form } from '@inertiajs/vue3';
import AdminNav from '@/components/workspace/AdminNav.vue';
import PaginationLinks from '@/components/workspace/PaginationLinks.vue';
import { Button } from '@/components/ui/button';
import { Textarea } from '@/components/ui/textarea';
import { dashboard } from '@/routes';
import { index as adminFrameworks } from '@/routes/admin/frameworks';
import { update } from '@/routes/admin/contents';
import type { Paginated } from '@/types/workspace';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Admin', href: adminFrameworks() },
            { title: 'Konten', href: '#' },
        ],
    },
});

defineProps<{
    contents: Paginated<{
        id: number;
        overview: string | null;
        instructions: string | null;
        tips: string | null;
        framework: { id: number; name: string; slug: string };
    }>;
}>();
</script>

<template>
    <Head title="Admin konten" />
    <div class="space-y-6 p-4 md:p-6">
        <AdminNav />
        <h1 class="text-2xl font-semibold">Konten edukasi</h1>
        <div class="space-y-4">
            <Form
                v-for="content in contents.data"
                :key="content.id"
                v-bind="update.form(content.id)"
                class="space-y-2 rounded-xl border p-4"
                v-slot="{ processing }"
            >
                <p class="font-medium">{{ content.framework.name }}</p>
                <Textarea
                    name="overview"
                    :default-value="content.overview ?? ''"
                    placeholder="Overview"
                />
                <Textarea
                    name="instructions"
                    :default-value="content.instructions ?? ''"
                    placeholder="Instruksi"
                />
                <Textarea
                    name="tips"
                    :default-value="content.tips ?? ''"
                    placeholder="Tips"
                />
                <Button type="submit" size="sm" :disabled="processing">
                    Simpan
                </Button>
            </Form>
        </div>
        <PaginationLinks :links="contents.links" />
    </div>
</template>
