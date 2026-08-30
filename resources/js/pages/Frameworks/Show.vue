<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import {
    store as favoriteStore,
    destroy as favoriteDestroy,
} from '@/routes/favorites';
import { create as documentsCreate } from '@/routes/documents';
import { show as exampleShow } from '@/routes/examples';
import { index as frameworksIndex, show } from '@/routes/frameworks';
import { show as templateShow } from '@/routes/templates';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Framework', href: frameworksIndex() },
        ],
    },
});

const page = usePage();

const props = defineProps<{
    framework: {
        name: string;
        slug: string;
        status: string;
        status_label: string;
        is_active: boolean;
        is_favorited: boolean;
        estimated_minutes: number | null;
        overview: string | null;
        problems_solved: string | null;
        when_to_use: string | null;
        when_not_to_use: string | null;
        instructions: string | null;
        concepts: { term: string; definition: string }[];
        mistakes: string | null;
        tips: string | null;
        limitations: string | null;
        use_cases: string[];
        questions: { question: string; help_text: string | null }[];
        examples: {
            id: number;
            title: string;
            summary: string | null;
            sector: { name: string };
        }[];
        templates: { id: number; name: string; description: string | null }[];
        related: {
            type: string;
            explanation: string | null;
            framework: { name: string; slug: string; status: string } | null;
        }[];
        aliases: string[];
    };
}>();

const currentBusiness = page.props.workspace?.currentBusiness;

function toggleFavorite(): void {
    if (props.framework.is_favorited) {
        router.delete(favoriteDestroy.url(props.framework.slug));
        return;
    }

    router.post(favoriteStore.url(), {
        framework_slug: props.framework.slug,
    });
}
</script>

<template>
    <Head :title="framework.name" />
    <div class="mx-auto max-w-4xl space-y-8 p-4 md:p-6">
        <header class="space-y-3">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-3xl font-semibold">{{ framework.name }}</h1>
                <Badge>{{ framework.status_label }}</Badge>
            </div>
            <p class="text-muted-foreground text-sm">
                {{ framework.estimated_minutes }} menit ·
                {{ framework.aliases.join(', ') }}
            </p>
            <div class="flex flex-wrap gap-2">
                <Button v-if="framework.is_active && currentBusiness" as-child>
                    <Link
                        :href="
                            documentsCreate({
                                business: currentBusiness.slug,
                                framework: framework.slug,
                            })
                        "
                    >
                        Gunakan framework
                    </Link>
                </Button>
                <Button v-else-if="!framework.is_active" disabled>
                    Coming Soon
                </Button>
                <Button variant="outline" type="button" @click="toggleFavorite">
                    {{
                        framework.is_favorited
                            ? 'Hapus favorit'
                            : 'Simpan ke favorit'
                    }}
                </Button>
            </div>
        </header>

        <section class="space-y-2">
            <h2 class="text-xl font-medium">Apa framework ini?</h2>
            <p class="leading-7 whitespace-pre-line">
                {{ framework.overview }}
            </p>
        </section>
        <section class="space-y-2">
            <h2 class="text-xl font-medium">Masalah yang diselesaikan</h2>
            <p class="leading-7">{{ framework.problems_solved }}</p>
        </section>
        <section class="grid gap-6 md:grid-cols-2">
            <div>
                <h2 class="mb-2 text-xl font-medium">Kapan dipakai</h2>
                <p>{{ framework.when_to_use }}</p>
            </div>
            <div>
                <h2 class="mb-2 text-xl font-medium">Kapan tidak dipakai</h2>
                <p>{{ framework.when_not_to_use }}</p>
            </div>
        </section>
        <section>
            <h2 class="mb-2 text-xl font-medium">Konsep inti</h2>
            <ul class="list-disc space-y-1 pl-5">
                <li v-for="concept in framework.concepts" :key="concept.term">
                    <strong>{{ concept.term }}:</strong>
                    {{ concept.definition }}
                </li>
            </ul>
        </section>
        <section>
            <h2 class="mb-2 text-xl font-medium">Kasus penggunaan</h2>
            <ul class="list-disc space-y-1 pl-5">
                <li v-for="useCase in framework.use_cases" :key="useCase">
                    {{ useCase }}
                </li>
            </ul>
        </section>
        <section>
            <h2 class="mb-2 text-xl font-medium">Cara memakai</h2>
            <p class="whitespace-pre-line">{{ framework.instructions }}</p>
        </section>
        <section>
            <h2 class="mb-2 text-xl font-medium">Pertanyaan pemandu</h2>
            <ul class="space-y-2">
                <li
                    v-for="question in framework.questions"
                    :key="question.question"
                    class="rounded-lg border p-3 text-sm"
                >
                    {{ question.question }}
                </li>
            </ul>
        </section>
        <section>
            <h2 class="mb-2 text-xl font-medium">Kesalahan umum</h2>
            <p>{{ framework.mistakes }}</p>
        </section>
        <section>
            <h2 class="mb-2 text-xl font-medium">Tips & batasan</h2>
            <p>{{ framework.tips }}</p>
            <p class="text-muted-foreground mt-2 text-sm">
                {{ framework.limitations }}
            </p>
        </section>
        <section>
            <h2 class="mb-2 text-xl font-medium">Contoh sektor</h2>
            <div class="grid gap-3 md:grid-cols-3">
                <article
                    v-for="example in framework.examples"
                    :key="example.id"
                    class="rounded-xl border p-3 text-sm"
                >
                    <p class="font-medium">{{ example.title }}</p>
                    <p class="text-muted-foreground">{{ example.summary }}</p>
                    <Link
                        class="text-primary text-xs underline"
                        :href="exampleShow(example.id)"
                    >
                        Lihat contoh
                    </Link>
                </article>
            </div>
        </section>
        <section>
            <h2 class="mb-2 text-xl font-medium">Template</h2>
            <div class="grid gap-3 md:grid-cols-2">
                <article
                    v-for="template in framework.templates"
                    :key="template.id"
                    class="rounded-xl border p-3 text-sm"
                >
                    <p class="font-medium">{{ template.name }}</p>
                    <p class="text-muted-foreground">
                        {{ template.description }}
                    </p>
                    <Link
                        class="text-primary text-xs underline"
                        :href="templateShow(template.id)"
                    >
                        Lihat template
                    </Link>
                </article>
            </div>
        </section>
        <section>
            <h2 class="mb-2 text-xl font-medium">Framework terkait</h2>
            <ul class="space-y-2">
                <li
                    v-for="item in framework.related"
                    :key="item.type + (item.framework?.slug ?? '')"
                >
                    <Link
                        v-if="item.framework"
                        :href="show(item.framework.slug)"
                        class="text-primary underline"
                    >
                        {{ item.framework.name }}
                    </Link>
                    <span class="text-muted-foreground text-sm">
                        — {{ item.explanation }}
                    </span>
                </li>
            </ul>
        </section>
    </div>
</template>
