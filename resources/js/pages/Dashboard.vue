<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';
import { create as businessesCreate } from '@/routes/businesses';
import { create as compareCreate } from '@/routes/compare';
import {
    edit as documentsEdit,
    show as documentsShow,
} from '@/routes/documents';
import { index as frameworksIndex } from '@/routes/frameworks';
import { index as journeysIndex } from '@/routes/journeys';
import type { FrameworkDocumentPayload } from '@/types/workspace';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
    },
});

defineProps<{
    business: { name: string; slug: string } | null;
    drafts: FrameworkDocumentPayload[];
    recent: FrameworkDocumentPayload[];
    recommended: {
        name: string;
        slug: string;
        short_description: string | null;
        status: string;
    }[];
    comparisonSuggestions: { message: string; framework_slug: string }[];
    progress: {
        completed_frameworks: number;
        active_documents: number;
        categories_explored: number;
    };
}>();
</script>

<template>
    <Head title="Dashboard" />
    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold">
                {{ business ? business.name : 'Workspace bisnis' }}
            </h1>
            <p class="text-muted-foreground mt-1 text-sm">
                Learn → Apply → Connect → Improve
            </p>
        </div>

        <div
            v-if="!business"
            class="rounded-xl border border-dashed p-8 text-center"
        >
            <p class="mb-4">
                Mulai dengan membuat profil bisnis agar framework dapat
                menggunakan konteks bisnis Anda.
            </p>
            <Button as-child>
                <Link :href="businessesCreate()">Buat profil bisnis</Link>
            </Button>
        </div>

        <template v-else>
            <div class="grid gap-4 md:grid-cols-3">
                <Card>
                    <CardHeader>
                        <CardTitle>Framework selesai</CardTitle>
                    </CardHeader>
                    <CardContent class="text-3xl font-semibold">
                        {{ progress.completed_frameworks }}
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Dokumen aktif</CardTitle>
                    </CardHeader>
                    <CardContent class="text-3xl font-semibold">
                        {{ progress.active_documents }}
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Framework disentuh</CardTitle>
                    </CardHeader>
                    <CardContent class="text-3xl font-semibold">
                        {{ progress.categories_explored }}
                    </CardContent>
                </Card>
            </div>

            <section class="space-y-3">
                <h2 class="font-medium">Lanjutkan pekerjaan</h2>
                <p
                    v-if="drafts.length === 0"
                    class="text-muted-foreground text-sm"
                >
                    Pilih framework pertama untuk mulai menganalisis bisnis
                    Anda.
                </p>
                <div class="grid gap-3 md:grid-cols-2">
                    <Link
                        v-for="document in drafts"
                        :key="document.uuid"
                        :href="
                            documentsEdit({
                                business: document.business.slug,
                                document: document.uuid,
                            })
                        "
                        class="hover:bg-muted/40 rounded-xl border p-4"
                    >
                        <p class="font-medium">{{ document.title }}</p>
                        <p class="text-muted-foreground text-sm">
                            {{ document.framework.name }} ·
                            {{ document.status_label }}
                        </p>
                    </Link>
                </div>
            </section>

            <section class="space-y-3">
                <h2 class="font-medium">Rekomendasi berikutnya</h2>
                <div class="grid gap-3 md:grid-cols-2">
                    <Link
                        v-for="item in recommended"
                        :key="item.slug"
                        :href="`/app/frameworks/${item.slug}`"
                        class="hover:bg-muted/40 rounded-xl border p-4"
                    >
                        <p class="font-medium">{{ item.name }}</p>
                        <p class="text-muted-foreground text-sm">
                            {{ item.short_description }}
                        </p>
                    </Link>
                </div>
            </section>

            <section v-if="comparisonSuggestions.length" class="space-y-3">
                <h2 class="font-medium">Saran perbandingan</h2>
                <Link
                    v-for="suggestion in comparisonSuggestions"
                    :key="suggestion.message"
                    :href="
                        business
                            ? compareCreate.url(business.slug, {
                                  query: {
                                      framework: suggestion.framework_slug,
                                  },
                              })
                            : '#'
                    "
                    class="hover:bg-muted/40 block rounded-xl border p-4 text-sm"
                >
                    {{ suggestion.message }}
                </Link>
            </section>

            <section class="space-y-3">
                <h2 class="font-medium">Dokumen terbaru</h2>
                <p
                    v-if="recent.length === 0"
                    class="text-muted-foreground text-sm"
                >
                    Belum ada dokumen.
                </p>
                <div class="overflow-x-auto rounded-xl border">
                    <table class="w-full text-sm">
                        <thead class="bg-muted/50 text-left">
                            <tr>
                                <th class="p-3">Framework</th>
                                <th class="p-3">Dokumen</th>
                                <th class="p-3">Periode</th>
                                <th class="p-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="document in recent"
                                :key="document.uuid"
                                class="border-t"
                            >
                                <td class="p-3">
                                    {{ document.framework.name }}
                                </td>
                                <td class="p-3">
                                    <Link
                                        :href="
                                            documentsShow({
                                                business:
                                                    document.business.slug,
                                                document: document.uuid,
                                            })
                                        "
                                        class="underline"
                                    >
                                        {{ document.title }}
                                    </Link>
                                </td>
                                <td class="p-3">
                                    {{ document.period_label }}
                                </td>
                                <td class="p-3">{{ document.status_label }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="flex flex-wrap gap-2">
                <Button as-child variant="outline">
                    <Link :href="frameworksIndex()">Jelajahi framework</Link>
                </Button>
                <Button as-child variant="outline">
                    <Link :href="journeysIndex()">Mulai journey</Link>
                </Button>
            </div>
        </template>
    </div>
</template>
