<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { index as contentsIndex } from '@/routes/admin/contents';
import { index as examplesIndex } from '@/routes/admin/examples';
import { index as frameworksIndex } from '@/routes/admin/frameworks';
import { index as journeysIndex } from '@/routes/admin/journeys';
import { index as sectorsIndex } from '@/routes/admin/sectors';
import { index as templatesIndex } from '@/routes/admin/templates';

const items = [
    { title: 'Framework', href: frameworksIndex() },
    { title: 'Konten', href: contentsIndex() },
    { title: 'Contoh', href: examplesIndex() },
    { title: 'Template', href: templatesIndex() },
    { title: 'Journey', href: journeysIndex() },
    { title: 'Sektor', href: sectorsIndex() },
];
</script>

<template>
    <nav class="flex flex-wrap gap-2 border-b pb-3">
        <Link
            v-for="item in items"
            :key="item.title"
            :href="item.href"
            class="hover:bg-muted rounded-md px-3 py-1.5 text-sm"
        >
            {{ item.title }}
        </Link>
    </nav>
</template>
