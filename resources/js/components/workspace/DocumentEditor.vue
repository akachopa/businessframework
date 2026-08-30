<script setup lang="ts">
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { Check, Circle, LoaderCircle } from '@lucide/vue';
import FrameworkRenderer from '@/components/Renderers/FrameworkRenderer.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { csrfHeaders } from '@/lib/csrf';
import {
    archive,
    complete,
    data as saveDocumentData,
    duplicate,
    importMethod,
    print as printDocument,
    restore,
    review,
    show as showDocument,
} from '@/routes/documents';
import type {
    AutosaveStatus,
    ContextSuggestion,
    FrameworkDocumentPayload,
    ImportSource,
    Statement,
} from '@/types/workspace';

const props = defineProps<{
    document: FrameworkDocumentPayload;
    suggestions: ContextSuggestion[];
    importSources: ImportSource[];
}>();

const schema = props.document.schema ?? { renderer: 'form', sections: [] };
const title = ref(props.document.title);
const notes = ref(props.document.notes ?? '');
const keyInsights = ref(props.document.key_insights ?? '');
const decisions = ref(props.document.decisions ?? '');
const nextActions = ref(props.document.next_actions ?? '');
const documentData = ref<Record<string, unknown>>({
    ...props.document.document_data,
});
const autosave = ref<AutosaveStatus>('idle');
const errorMessage = ref<string | null>(null);
const sourceUuid = ref(props.importSources[0]?.uuid ?? '');
let timer: ReturnType<typeof setTimeout> | null = null;

const isDraft = computed(() => props.document.status === 'draft');
const focusMode = ref(false);
const params = {
    business: props.document.business.slug,
    document: props.document.uuid,
};

function scheduleSave(): void {
    if (!isDraft.value) {
        return;
    }

    autosave.value = 'saving';
    errorMessage.value = null;

    if (timer) {
        clearTimeout(timer);
    }

    timer = setTimeout(() => {
        void persist();
    }, 1200);
}

async function persist(): Promise<void> {
    autosave.value = 'saving';

    try {
        const response = await fetch(saveDocumentData.url(params), {
            method: 'PATCH',
            credentials: 'same-origin',
            headers: csrfHeaders(),
            body: JSON.stringify({
                document_data: documentData.value,
                title: title.value,
                notes: notes.value || null,
                key_insights: keyInsights.value || null,
                decisions: decisions.value || null,
                next_actions: nextActions.value || null,
            }),
        });

        if (!response.ok) {
            const body = (await response.json().catch(() => null)) as {
                message?: string;
                errors?: Record<string, string[]>;
            } | null;
            errorMessage.value =
                body?.errors?.document_data?.[0] ??
                body?.message ??
                'Gagal menyimpan. Periksa isian Anda.';
            autosave.value = 'failed';
            return;
        }

        autosave.value = 'saved';
    } catch {
        autosave.value = 'failed';
        errorMessage.value = 'Gagal menyimpan. Periksa koneksi Anda.';
    }
}

function onFieldUpdate(patch: Record<string, unknown>): void {
    documentData.value = { ...documentData.value, ...patch };
    scheduleSave();
}

function applySuggestion(field: string, value: string): void {
    const current = documentData.value[field];

    if (Array.isArray(current)) {
        const next: Statement[] = [
            ...(current as Statement[]),
            {
                id: crypto.randomUUID(),
                text: value,
                evidence: [],
                importance: 3,
                confidence: 3,
            },
        ];
        onFieldUpdate({ ...documentData.value, [field]: next });
        return;
    }

    onFieldUpdate({
        ...documentData.value,
        [field]: value,
    });
}

function reviewDocument(): void {
    router.post(review.url(params));
}

function completeDocument(): void {
    if (timer) {
        clearTimeout(timer);
        timer = null;
    }

    void persist().then(() => {
        if (autosave.value === 'failed') {
            return;
        }

        router.post(
            complete.url(params),
            {},
            {
                preserveScroll: true,
                onError: (errors) => {
                    const first = errors.document ?? Object.values(errors)[0];
                    errorMessage.value = Array.isArray(first)
                        ? String(first[0])
                        : String(first ?? 'Tidak bisa menandai selesai.');
                },
            },
        );
    });
}

function archiveDocument(): void {
    router.post(archive.url(params));
}

function restoreDocument(): void {
    router.post(restore.url(params));
}

function duplicateDocument(): void {
    router.post(duplicate.url(params));
}

function importFromSource(): void {
    if (!sourceUuid.value) {
        return;
    }

    router.post(importMethod.url(params), {
        source_document_uuid: sourceUuid.value,
    });
}

watch(title, () => scheduleSave());
watch(notes, () => scheduleSave());
watch(keyInsights, () => scheduleSave());
watch(decisions, () => scheduleSave());
watch(nextActions, () => scheduleSave());

onBeforeUnmount(() => {
    if (timer) {
        clearTimeout(timer);
    }
});
</script>

<template>
    <div class="space-y-6">
        <div
            class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between"
        >
            <div class="min-w-0 space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <Badge variant="outline">
                        {{ document.framework.name }}
                    </Badge>
                    <Badge>{{ document.status_label }}</Badge>
                    <span class="text-muted-foreground text-xs">
                        <span
                            v-if="autosave === 'saving'"
                            class="inline-flex items-center gap-1"
                        >
                            <LoaderCircle class="size-3 animate-spin" />
                            Menyimpan…
                        </span>
                        <span
                            v-else-if="autosave === 'saved'"
                            class="inline-flex items-center gap-1 text-emerald-700"
                        >
                            <Check class="size-3" />
                            Tersimpan
                        </span>
                        <span
                            v-else-if="autosave === 'failed'"
                            class="text-destructive"
                        >
                            Gagal menyimpan
                        </span>
                        <span v-else class="inline-flex items-center gap-1">
                            <Circle class="size-3" />
                            Siap
                        </span>
                    </span>
                </div>
                <Input
                    v-if="isDraft"
                    v-model="title"
                    class="h-auto border-none px-0 text-2xl font-semibold shadow-none md:text-3xl"
                />
                <h1 v-else class="text-2xl font-semibold tracking-tight">
                    {{ document.title }}
                </h1>
                <p class="text-muted-foreground text-sm">
                    {{ document.purpose }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <Button v-if="isDraft" @click="completeDocument">
                    Tandai selesai
                </Button>
                <Button
                    v-if="document.status === 'completed'"
                    variant="outline"
                    @click="reviewDocument"
                >
                    Tandai direview
                </Button>
                <Button
                    v-if="
                        document.status === 'completed' ||
                        document.status === 'reviewed'
                    "
                    variant="outline"
                    @click="archiveDocument"
                >
                    Arsipkan
                </Button>
                <Button
                    v-if="document.status === 'archived'"
                    variant="outline"
                    @click="restoreDocument"
                >
                    Pulihkan
                </Button>
                <Button variant="outline" @click="duplicateDocument">
                    Duplikat
                </Button>
                <Button as-child variant="outline">
                    <a :href="printDocument.url(params)" target="_blank">
                        Cetak
                    </a>
                </Button>
                <Button as-child variant="ghost">
                    <a :href="showDocument.url(params)">Lihat</a>
                </Button>
                <Button
                    type="button"
                    variant="ghost"
                    @click="focusMode = !focusMode"
                >
                    {{ focusMode ? 'Mode panduan' : 'Mode fokus' }}
                </Button>
            </div>
        </div>

        <p v-if="errorMessage" class="text-destructive text-sm">
            {{ errorMessage }}
        </p>

        <div
            class="grid gap-6"
            :class="focusMode ? '' : 'xl:grid-cols-[minmax(0,1fr)_280px]'"
        >
            <FrameworkRenderer
                :schema="schema"
                :data="documentData"
                :readonly="!isDraft"
                @update:data="onFieldUpdate"
            />

            <aside v-if="!focusMode" class="space-y-4">
                <div
                    v-if="document.completion"
                    class="rounded-xl border p-4 text-sm"
                >
                    <p class="font-semibold">Kelengkapan</p>
                    <p class="text-muted-foreground mt-1">
                        {{ document.completion.completed }} /
                        {{ document.completion.total }} bagian ·
                        {{ document.completion.percentage }}%
                    </p>
                    <p
                        v-if="document.completion.missing.length"
                        class="text-muted-foreground mt-2 text-xs"
                    >
                        Belum terisi:
                        {{ document.completion.missing.join(', ') }}
                    </p>
                </div>

                <div v-if="suggestions.length" class="rounded-xl border p-4">
                    <h2 class="text-sm font-semibold">Saran dari konteks</h2>
                    <div class="mt-2 space-y-3">
                        <div
                            v-for="suggestion in suggestions"
                            :key="suggestion.field"
                        >
                            <p class="text-muted-foreground text-xs">
                                {{ suggestion.label }}
                            </p>
                            <button
                                v-for="value in suggestion.values"
                                :key="value"
                                type="button"
                                class="hover:bg-muted mt-1 block w-full rounded-md border px-2 py-1 text-left text-xs"
                                :disabled="!isDraft"
                                @click="
                                    applySuggestion(suggestion.field, value)
                                "
                            >
                                {{ value }}
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    v-if="importSources.length && isDraft"
                    class="rounded-xl border p-4"
                >
                    <h2 class="text-sm font-semibold">Impor dari framework</h2>
                    <select
                        v-model="sourceUuid"
                        class="border-input mt-2 h-9 w-full rounded-md border bg-transparent px-2 text-sm"
                    >
                        <option
                            v-for="source in importSources"
                            :key="source.uuid"
                            :value="source.uuid"
                        >
                            {{ source.framework }} · {{ source.title }}
                        </option>
                    </select>
                    <Button
                        size="sm"
                        class="mt-2"
                        variant="outline"
                        @click="importFromSource"
                    >
                        Impor data
                    </Button>
                </div>

                <div class="rounded-xl border p-4">
                    <h2 class="text-sm font-semibold">Catatan</h2>
                    <Textarea
                        v-if="isDraft"
                        v-model="notes"
                        class="mt-2 min-h-24"
                    />
                    <p v-else class="text-muted-foreground mt-2 text-sm">
                        {{ document.notes || '—' }}
                    </p>
                </div>
                <div class="rounded-xl border p-4">
                    <h2 class="text-sm font-semibold">Insight</h2>
                    <Textarea
                        v-if="isDraft"
                        v-model="keyInsights"
                        class="mt-2 min-h-20"
                    />
                    <p v-else class="text-muted-foreground mt-2 text-sm">
                        {{ document.key_insights || '—' }}
                    </p>
                </div>
                <div class="rounded-xl border p-4">
                    <h2 class="text-sm font-semibold">Keputusan</h2>
                    <Textarea
                        v-if="isDraft"
                        v-model="decisions"
                        class="mt-2 min-h-20"
                    />
                    <p v-else class="text-muted-foreground mt-2 text-sm">
                        {{ document.decisions || '—' }}
                    </p>
                </div>
                <div class="rounded-xl border p-4">
                    <h2 class="text-sm font-semibold">Aksi berikutnya</h2>
                    <Textarea
                        v-if="isDraft"
                        v-model="nextActions"
                        class="mt-2 min-h-20"
                    />
                    <p v-else class="text-muted-foreground mt-2 text-sm">
                        {{ document.next_actions || '—' }}
                    </p>
                </div>
            </aside>
        </div>
    </div>
</template>
