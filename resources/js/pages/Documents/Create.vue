<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Form } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { dashboard } from '@/routes';
import { index as documentsIndex, store } from '@/routes/documents';

const props = defineProps<{
    business: { name: string; slug: string };
    framework: { name: string; slug: string };
    templates: { id: number; name: string; description: string | null }[];
    examples: { id: number; title: string; summary: string | null }[];
    selectedTemplateId: number | null;
    selectedExampleId: number | null;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            {
                title: 'Dokumen baru',
                href: documentsIndex(props.business.slug),
            },
        ],
    },
});
</script>

<template>
    <Head :title="`Dokumen ${framework.name}`" />
    <div class="mx-auto max-w-2xl space-y-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">
                Buat dokumen {{ framework.name }}
            </h1>
            <p class="text-muted-foreground text-sm">{{ business.name }}</p>
        </div>
        <Form
            v-bind="
                store.form({
                    business: business.slug,
                    framework: framework.slug,
                })
            "
            class="space-y-4"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="title">Judul</Label>
                <Input
                    id="title"
                    name="title"
                    required
                    :default-value="`${framework.name} ${business.name}`"
                />
                <InputError :message="errors.title" />
            </div>
            <div class="grid gap-2">
                <Label for="purpose">Tujuan</Label>
                <Textarea id="purpose" name="purpose" />
            </div>
            <div class="grid gap-2">
                <Label for="period_label">Periode</Label>
                <Input
                    id="period_label"
                    name="period_label"
                    placeholder="Q1 2026"
                />
            </div>
            <div v-if="templates.length" class="grid gap-2">
                <Label for="template_id">Template</Label>
                <select
                    id="template_id"
                    name="template_id"
                    class="border-input h-9 rounded-md border bg-transparent px-3 text-sm"
                >
                    <option value="">Tanpa template</option>
                    <option
                        v-for="template in templates"
                        :key="template.id"
                        :value="template.id"
                        :selected="template.id === selectedTemplateId"
                    >
                        {{ template.name }}
                    </option>
                </select>
            </div>
            <div v-if="examples.length" class="grid gap-2">
                <Label for="example_id">Mulai dari contoh</Label>
                <select
                    id="example_id"
                    name="example_id"
                    class="border-input h-9 rounded-md border bg-transparent px-3 text-sm"
                >
                    <option value="">Tanpa contoh</option>
                    <option
                        v-for="example in examples"
                        :key="example.id"
                        :value="example.id"
                        :selected="example.id === selectedExampleId"
                    >
                        {{ example.title }}
                    </option>
                </select>
            </div>
            <Button type="submit" :disabled="processing">Buat dokumen</Button>
        </Form>
    </div>
</template>
