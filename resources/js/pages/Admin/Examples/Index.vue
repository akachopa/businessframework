<script setup lang="ts">
import { Head, Form } from '@inertiajs/vue3';
import AdminNav from '@/components/workspace/AdminNav.vue';
import PaginationLinks from '@/components/workspace/PaginationLinks.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { dashboard } from '@/routes';
import { store, update } from '@/routes/admin/examples';
import { index as adminFrameworks } from '@/routes/admin/frameworks';
import type { Paginated } from '@/types/workspace';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Admin', href: adminFrameworks() },
            { title: 'Contoh', href: '#' },
        ],
    },
});

defineProps<{
    examples: Paginated<{
        id: number;
        title: string;
        summary: string | null;
        is_featured: boolean;
        published_at: string | null;
        framework: { id: number; name: string };
        sector: { id: number; name: string };
    }>;
    frameworks: { id: number; name: string }[];
    sectors: { id: number; name: string }[];
}>();
</script>

<template>
    <Head title="Admin contoh" />
    <div class="space-y-6 p-4 md:p-6">
        <AdminNav />
        <h1 class="text-2xl font-semibold">Contoh sektor</h1>
        <Form
            v-bind="store.form()"
            class="grid gap-3 rounded-xl border p-4 md:grid-cols-2"
            v-slot="{ processing }"
        >
            <div class="grid gap-2">
                <Label for="title">Judul</Label>
                <Input id="title" name="title" required />
            </div>
            <div class="grid gap-2">
                <Label for="framework_id">Framework</Label>
                <select
                    id="framework_id"
                    name="framework_id"
                    required
                    class="border-input h-9 rounded-md border bg-transparent px-3 text-sm"
                >
                    <option
                        v-for="framework in frameworks"
                        :key="framework.id"
                        :value="framework.id"
                    >
                        {{ framework.name }}
                    </option>
                </select>
            </div>
            <div class="grid gap-2">
                <Label for="sector_id">Sektor</Label>
                <select
                    id="sector_id"
                    name="sector_id"
                    required
                    class="border-input h-9 rounded-md border bg-transparent px-3 text-sm"
                >
                    <option
                        v-for="sector in sectors"
                        :key="sector.id"
                        :value="sector.id"
                    >
                        {{ sector.name }}
                    </option>
                </select>
            </div>
            <div class="grid gap-2 md:col-span-2">
                <Label for="summary">Ringkasan</Label>
                <Textarea id="summary" name="summary" />
            </div>
            <input type="hidden" name="example_data[notes]" value="" />
            <Button type="submit" :disabled="processing">Tambah contoh</Button>
        </Form>
        <div class="space-y-3">
            <Form
                v-for="example in examples.data"
                :key="example.id"
                v-bind="update.form(example.id)"
                class="grid gap-2 rounded-xl border p-4 md:grid-cols-2"
                v-slot="{ processing }"
            >
                <Input name="title" :default-value="example.title" />
                <Textarea
                    name="summary"
                    :default-value="example.summary ?? ''"
                />
                <label class="flex items-center gap-2 text-sm">
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        :checked="example.is_featured"
                    />
                    Featured
                </label>
                <Button type="submit" size="sm" :disabled="processing">
                    Simpan
                </Button>
            </Form>
        </div>
        <PaginationLinks :links="examples.links" />
    </div>
</template>
