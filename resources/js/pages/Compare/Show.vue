<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import type { ComparisonResult } from '@/types/workspace';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Perbandingan', href: '#' },
        ],
    },
});

defineProps<{
    business: { name: string; slug: string };
    comparison: ComparisonResult;
    title: string;
}>();

function display(value: unknown): string {
    if (value == null || value === '') {
        return '—';
    }

    if (typeof value === 'string' || typeof value === 'number') {
        return String(value);
    }

    if (Array.isArray(value)) {
        return value
            .map((item) => {
                if (typeof item === 'string') {
                    return item;
                }

                if (item && typeof item === 'object' && 'text' in item) {
                    return String((item as { text: string }).text);
                }

                return JSON.stringify(item);
            })
            .filter(Boolean)
            .join('\n');
    }

    return JSON.stringify(value);
}
</script>

<template>
    <Head :title="title" />
    <div class="space-y-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">{{ title }}</h1>
            <p class="text-muted-foreground text-sm">{{ business.name }}</p>
        </div>
        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full min-w-[720px] text-sm">
                <thead class="bg-muted/50">
                    <tr>
                        <th class="p-3 text-left">Bagian</th>
                        <th
                            v-for="document in comparison.documents"
                            :key="document.uuid"
                            class="p-3 text-left"
                        >
                            {{ document.title }}
                            <span class="text-muted-foreground block text-xs">
                                {{ document.period_label }}
                            </span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="section in comparison.sections"
                        :key="section.key"
                        class="border-t align-top"
                    >
                        <td class="p-3 font-medium">
                            {{ section.label }}
                            <p
                                v-if="section.change_summary.added.length"
                                class="text-muted-foreground mt-1 text-xs"
                            >
                                Bertambah:
                                {{ section.change_summary.added.join(', ') }}
                            </p>
                            <p
                                v-if="section.change_summary.removed.length"
                                class="text-muted-foreground text-xs"
                            >
                                Hilang:
                                {{ section.change_summary.removed.join(', ') }}
                            </p>
                        </td>
                        <td
                            v-for="(value, index) in section.values"
                            :key="index"
                            class="p-3 whitespace-pre-line"
                        >
                            {{ display(value) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
