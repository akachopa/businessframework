<script setup lang="ts">
import { Head, Form } from '@inertiajs/vue3';
import AdminNav from '@/components/workspace/AdminNav.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { dashboard } from '@/routes';
import { index as adminFrameworks, update } from '@/routes/admin/frameworks';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Admin', href: adminFrameworks() },
            { title: 'Ubah', href: '#' },
        ],
    },
});

defineProps<{
    framework: {
        id: number;
        name: string;
        slug: string;
        short_description: string | null;
        status: string;
        difficulty: string;
        estimated_minutes: number | null;
        renderer: string;
        is_featured: boolean;
        sort_order: number;
        overview: string | null;
        problems_solved: string | null;
        when_to_use: string | null;
        when_not_to_use: string | null;
        instructions: string | null;
        mistakes: string | null;
        tips: string | null;
        limitations: string | null;
    };
}>();
</script>

<template>
    <Head :title="`Ubah ${framework.name}`" />
    <div class="space-y-6 p-4 md:p-6">
        <AdminNav />
        <h1 class="text-2xl font-semibold">Ubah {{ framework.name }}</h1>
        <Form
            v-bind="update.form(framework.slug)"
            class="mx-auto max-w-3xl space-y-4"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="name">Nama</Label>
                <Input id="name" name="name" :default-value="framework.name" />
                <InputError :message="errors.name" />
            </div>
            <div class="grid gap-2">
                <Label for="short_description">Deskripsi singkat</Label>
                <Textarea
                    id="short_description"
                    name="short_description"
                    :default-value="framework.short_description ?? ''"
                />
            </div>
            <div class="grid gap-2 md:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="status">Status</Label>
                    <select
                        id="status"
                        name="status"
                        class="border-input h-9 rounded-md border bg-transparent px-3 text-sm"
                        :value="framework.status"
                    >
                        <option value="active">Aktif</option>
                        <option value="coming_soon">Coming Soon</option>
                    </select>
                </div>
                <div class="grid gap-2">
                    <Label for="difficulty">Kesulitan</Label>
                    <select
                        id="difficulty"
                        name="difficulty"
                        class="border-input h-9 rounded-md border bg-transparent px-3 text-sm"
                        :value="framework.difficulty"
                    >
                        <option value="beginner">Pemula</option>
                        <option value="intermediate">Menengah</option>
                        <option value="advanced">Lanjutan</option>
                    </select>
                </div>
            </div>
            <div class="grid gap-2 md:grid-cols-3">
                <div class="grid gap-2">
                    <Label for="estimated_minutes">Menit</Label>
                    <Input
                        id="estimated_minutes"
                        name="estimated_minutes"
                        type="number"
                        :default-value="framework.estimated_minutes ?? 30"
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="renderer">Renderer</Label>
                    <Input
                        id="renderer"
                        name="renderer"
                        :default-value="framework.renderer"
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="sort_order">Urutan</Label>
                    <Input
                        id="sort_order"
                        name="sort_order"
                        type="number"
                        :default-value="framework.sort_order"
                    />
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input
                    type="checkbox"
                    name="is_featured"
                    value="1"
                    :checked="framework.is_featured"
                />
                Featured
            </label>
            <div class="grid gap-2">
                <Label for="overview">Overview</Label>
                <Textarea
                    id="overview"
                    name="overview"
                    :default-value="framework.overview ?? ''"
                />
            </div>
            <div class="grid gap-2">
                <Label for="instructions">Cara memakai</Label>
                <Textarea
                    id="instructions"
                    name="instructions"
                    :default-value="framework.instructions ?? ''"
                />
            </div>
            <div class="grid gap-2 md:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="when_to_use">Kapan dipakai</Label>
                    <Textarea
                        id="when_to_use"
                        name="when_to_use"
                        :default-value="framework.when_to_use ?? ''"
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="when_not_to_use">Kapan tidak</Label>
                    <Textarea
                        id="when_not_to_use"
                        name="when_not_to_use"
                        :default-value="framework.when_not_to_use ?? ''"
                    />
                </div>
            </div>
            <div class="grid gap-2">
                <Label for="problems_solved">Masalah yang diselesaikan</Label>
                <Textarea
                    id="problems_solved"
                    name="problems_solved"
                    :default-value="framework.problems_solved ?? ''"
                />
            </div>
            <div class="grid gap-2">
                <Label for="mistakes">Kesalahan umum</Label>
                <Textarea
                    id="mistakes"
                    name="mistakes"
                    :default-value="framework.mistakes ?? ''"
                />
            </div>
            <div class="grid gap-2">
                <Label for="limitations">Batasan</Label>
                <Textarea
                    id="limitations"
                    name="limitations"
                    :default-value="framework.limitations ?? ''"
                />
            </div>
            <Button type="submit" :disabled="processing">Simpan</Button>
        </Form>
    </div>
</template>
