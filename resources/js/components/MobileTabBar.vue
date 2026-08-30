<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Building2, Compass, FileText, LayoutGrid, Map } from '@lucide/vue';
import { dashboard } from '@/routes';
import { index as businessesIndex } from '@/routes/businesses';
import { index as documentsIndex } from '@/routes/documents';
import { index as frameworksIndex } from '@/routes/frameworks';
import { index as journeysIndex } from '@/routes/journeys';
import { cn } from '@/lib/utils';

const page = usePage();
const current = computed(() => page.props.workspace?.currentBusiness ?? null);

const items = computed(() => [
    { title: 'Home', href: dashboard().url, icon: LayoutGrid },
    { title: 'Explore', href: frameworksIndex().url, icon: Compass },
    {
        title: 'Dokumen',
        href: current.value
            ? documentsIndex.url(current.value.slug)
            : businessesIndex().url,
        icon: FileText,
    },
    { title: 'Journey', href: journeysIndex().url, icon: Map },
    { title: 'Bisnis', href: businessesIndex().url, icon: Building2 },
]);
</script>

<template>
    <nav
        class="bg-background/95 border-border supports-backdrop-filter:bg-background/80 fixed inset-x-0 bottom-0 z-40 border-t backdrop-blur md:hidden"
    >
        <ul class="grid grid-cols-5">
            <li v-for="item in items" :key="item.title">
                <Link
                    :href="item.href"
                    :class="
                        cn(
                            'text-muted-foreground flex flex-col items-center gap-1 py-2 text-[11px]',
                            page.url.startsWith(item.href) && 'text-foreground',
                        )
                    "
                >
                    <component :is="item.icon" class="size-4" />
                    {{ item.title }}
                </Link>
            </li>
        </ul>
    </nav>
</template>
