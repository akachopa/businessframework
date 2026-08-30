<script setup lang="ts">
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Statement } from '@/types/workspace';

const props = defineProps<{
    modelValue: Statement[];
    label: string;
    readonly?: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: Statement[]): void;
}>();

const expanded = ref<string | null>(null);

const visibleItems = computed(() => {
    if (props.readonly) {
        return props.modelValue.filter((item) => item.text.trim() !== '');
    }

    return props.modelValue;
});

function add(): void {
    emit('update:modelValue', [
        ...props.modelValue,
        {
            id: crypto.randomUUID(),
            text: '',
            evidence: [],
            importance: 3,
            confidence: 3,
        },
    ]);
}

function update(id: string, patch: Partial<Statement>): void {
    emit(
        'update:modelValue',
        props.modelValue.map((item) =>
            item.id === id ? { ...item, ...patch } : item,
        ),
    );
}

function remove(id: string): void {
    emit(
        'update:modelValue',
        props.modelValue.filter((item) => item.id !== id),
    );
}

function onTextInput(id: string, event: Event): void {
    const target = event.target;

    if (target instanceof HTMLTextAreaElement) {
        update(id, { text: target.value });
    }
}
</script>

<template>
    <section class="space-y-3">
        <div class="flex items-center justify-between gap-2">
            <h3 class="text-sm font-medium">{{ label }}</h3>
            <Button
                v-if="!readonly"
                type="button"
                size="sm"
                variant="outline"
                @click="add"
            >
                Tambah
            </Button>
        </div>
        <div
            v-if="visibleItems.length === 0"
            class="text-muted-foreground rounded-lg border border-dashed p-4 text-sm"
        >
            Belum ada poin.
        </div>
        <article
            v-for="item in visibleItems"
            :key="item.id"
            class="space-y-2 rounded-lg border p-3"
        >
            <textarea
                :value="item.text"
                :disabled="readonly"
                :aria-label="label"
                rows="2"
                placeholder="Tulis pernyataan konkret…"
                class="border-input w-full rounded-md border bg-transparent px-3 py-2 text-sm outline-none focus-visible:ring-2 disabled:cursor-not-allowed disabled:opacity-60"
                @input="onTextInput(item.id, $event)"
            />
            <button
                type="button"
                class="text-muted-foreground text-xs underline"
                @click="expanded = expanded === item.id ? null : item.id"
            >
                {{
                    expanded === item.id
                        ? 'Sembunyikan detail'
                        : 'Detail tambahan'
                }}
            </button>
            <div v-if="expanded === item.id" class="grid gap-2 md:grid-cols-2">
                <div class="grid gap-1">
                    <Label>Importance 1–5</Label>
                    <Input
                        type="number"
                        min="1"
                        max="5"
                        :model-value="item.importance ?? 3"
                        :disabled="readonly"
                        @update:model-value="
                            update(item.id, { importance: Number($event) })
                        "
                    />
                </div>
                <div class="grid gap-1">
                    <Label>Confidence 1–5</Label>
                    <Input
                        type="number"
                        min="1"
                        max="5"
                        :model-value="item.confidence ?? 3"
                        :disabled="readonly"
                        @update:model-value="
                            update(item.id, { confidence: Number($event) })
                        "
                    />
                </div>
                <div class="grid gap-1 md:col-span-2">
                    <Label>Evidence</Label>
                    <Input
                        :model-value="(item.evidence ?? []).join(', ')"
                        :disabled="readonly"
                        placeholder="Pisahkan dengan koma"
                        @update:model-value="
                            update(item.id, {
                                evidence: String($event)
                                    .split(',')
                                    .map((value) => value.trim())
                                    .filter(Boolean),
                            })
                        "
                    />
                </div>
            </div>
            <Button
                v-if="!readonly"
                type="button"
                size="sm"
                variant="ghost"
                @click="remove(item.id)"
            >
                Hapus
            </Button>
        </article>
    </section>
</template>
