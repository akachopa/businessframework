<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    links: { url: string | null; label: string; active: boolean }[];
}>();
</script>

<template>
    <nav v-if="links.length > 3" class="flex flex-wrap gap-1">
        <template v-for="(link, index) in links" :key="index">
            <Link
                v-if="link.url"
                :href="link.url"
                class="rounded-md border px-2 py-1 text-xs"
                :class="link.active ? 'bg-primary text-primary-foreground' : ''"
                v-html="link.label"
            />
            <span
                v-else
                class="text-muted-foreground rounded-md border px-2 py-1 text-xs"
                v-html="link.label"
            />
        </template>
    </nav>
</template>
