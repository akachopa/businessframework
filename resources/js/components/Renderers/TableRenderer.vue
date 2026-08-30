<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { FrameworkSchema } from '@/types/workspace';

const props = defineProps<{
    schema: FrameworkSchema;
    data: Record<string, unknown>;
    readonly?: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:data', value: Record<string, unknown>): void;
}>();

function rows(key: string): Record<string, unknown>[] {
    const value = props.data[key];
    return Array.isArray(value) ? (value as Record<string, unknown>[]) : [];
}

function setRows(key: string, value: Record<string, unknown>[]): void {
    emit('update:data', { ...props.data, [key]: value });
}

function add(key: string): void {
    setRows(key, [...rows(key), { id: crypto.randomUUID() }]);
}

function patch(key: string, id: string, field: string, value: string): void {
    setRows(
        key,
        rows(key).map((row) =>
            row.id === id ? { ...row, [field]: value } : row,
        ),
    );
}

const fields = computedFields();

function computedFields() {
    return (
        props.schema.item_fields ?? [
            { key: 'text', label: 'Item', type: 'text' },
            { key: 'owner', label: 'Owner', type: 'text' },
            { key: 'status', label: 'Status', type: 'text' },
        ]
    );
}
</script>

<template>
    <div class="space-y-8">
        <section v-for="section in schema.sections" :key="section.key">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="font-medium">{{ section.label }}</h3>
                <Button
                    v-if="!readonly"
                    type="button"
                    size="sm"
                    variant="outline"
                    @click="add(section.key)"
                >
                    Tambah baris
                </Button>
            </div>
            <div class="overflow-x-auto rounded-lg border">
                <table class="w-full min-w-[640px] text-sm">
                    <thead class="bg-muted/50">
                        <tr>
                            <th
                                v-for="field in fields"
                                :key="field.key"
                                class="p-2 text-left font-medium"
                            >
                                {{ field.label }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="row in rows(section.key)"
                            :key="String(row.id)"
                            class="border-t"
                        >
                            <td
                                v-for="field in fields"
                                :key="field.key"
                                class="p-2"
                            >
                                <Input
                                    :model-value="String(row[field.key] ?? '')"
                                    :disabled="readonly"
                                    @update:model-value="
                                        patch(
                                            section.key,
                                            String(row.id),
                                            field.key,
                                            String($event),
                                        )
                                    "
                                />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
