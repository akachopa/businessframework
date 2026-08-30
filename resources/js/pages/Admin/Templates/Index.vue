<script setup lang="ts">
import { Head, Form } from '@inertiajs/vue3';
import AdminNav from '@/components/workspace/AdminNav.vue';
import PaginationLinks from '@/components/workspace/PaginationLinks.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { dashboard } from '@/routes';
import { index as adminFrameworks } from '@/routes/admin/frameworks';
import { update } from '@/routes/admin/templates';
import type { Paginated } from '@/types/workspace';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Admin', href: adminFrameworks() },
            { title: 'Template', href: '#' },
        ],
    },
});

defineProps<{
    templates: Paginated<{
        id: number;
        name: string;
        description: string | null;
        template_data: Record<string, unknown>;
        framework: { id: number; name: string };
    }>;
}>();
</script>

<template>
    <Head title="Admin template" />
    <div class="space-y-6 p-4 md:p-6">
        <AdminNav />
        <h1 class="text-2xl font-semibold">Template</h1>
        <Form
            v-for="template in templates.data"
            :key="template.id"
            v-bind="update.form(template.id)"
            class="space-y-2 rounded-xl border p-4"
            v-slot="{ processing }"
        >
            <p class="text-muted-foreground text-sm">
                {{ template.framework.name }}
            </p>
            <Input name="name" :default-value="template.name" />
            <Textarea
                name="description"
                :default-value="template.description ?? ''"
            />
            <Textarea
                name="template_data"
                :default-value="JSON.stringify(template.template_data ?? {})"
            />
            <Button type="submit" size="sm" :disabled="processing"
                >Simpan</Button
            >
        </Form>
        <PaginationLinks :links="templates.links" />
    </div>
</template>
