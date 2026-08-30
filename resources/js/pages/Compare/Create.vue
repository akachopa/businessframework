<script setup lang="ts">
import { Head, Form } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { store } from '@/routes/compare';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Bandingkan', href: '#' },
        ],
    },
});

defineProps<{
    business: { name: string; slug: string };
    documents: {
        uuid: string;
        title: string;
        framework: string;
        framework_slug: string;
        period_label: string | null;
        status: string;
        updated_at: string | null;
    }[];
    framework: string;
}>();
</script>

<template>
    <Head title="Bandingkan dokumen" />
    <div class="mx-auto max-w-3xl space-y-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">Bandingkan dokumen</h1>
            <p class="text-muted-foreground text-sm">
                Pilih 2 sampai 4 dokumen dari framework yang sama.
            </p>
        </div>
        <Form
            v-bind="store.form(business.slug)"
            class="space-y-4"
            v-slot="{ processing }"
        >
            <label
                v-for="document in documents"
                :key="document.uuid"
                class="flex items-start gap-3 rounded-xl border p-4"
            >
                <input
                    type="checkbox"
                    name="document_uuids[]"
                    :value="document.uuid"
                    class="mt-1"
                />
                <span>
                    <span class="block font-medium">{{ document.title }}</span>
                    <span class="text-muted-foreground text-sm">
                        {{ document.framework }} ·
                        {{ document.period_label || 'Tanpa periode' }} ·
                        {{ document.status }}
                    </span>
                </span>
            </label>
            <p
                v-if="documents.length < 2"
                class="text-muted-foreground text-sm"
            >
                Buat setidaknya dua dokumen framework yang sama untuk
                membandingkan.
            </p>
            <Button
                type="submit"
                :disabled="processing || documents.length < 2"
            >
                Bandingkan
            </Button>
        </Form>
    </div>
</template>
