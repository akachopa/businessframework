<script setup lang="ts">
import { computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    create as businessesCreate,
    show as businessesShow,
} from '@/routes/businesses';

const page = usePage();

const businesses = computed(() => page.props.workspace?.businesses ?? []);
const current = computed(() => page.props.workspace?.currentBusiness ?? null);

function switchBusiness(slug: string): void {
    router.visit(businessesShow.url(slug));
}
</script>

<template>
    <div class="px-2">
        <Select
            v-if="businesses.length > 0 && current"
            :model-value="current.slug"
            @update:model-value="(value) => switchBusiness(String(value))"
        >
            <SelectTrigger class="w-full" aria-label="Pilih bisnis">
                <SelectValue :placeholder="current.name" />
            </SelectTrigger>
            <SelectContent>
                <SelectItem
                    v-for="business in businesses"
                    :key="business.slug"
                    :value="business.slug"
                >
                    {{ business.name }}
                </SelectItem>
            </SelectContent>
        </Select>
        <Link
            v-else
            :href="businessesCreate()"
            class="text-muted-foreground hover:text-foreground block px-2 text-sm"
        >
            Buat profil bisnis
        </Link>
    </div>
</template>
