<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AdminNav from '@/components/workspace/AdminNav.vue';
import { Badge } from '@/components/ui/badge';
import { dashboard } from '@/routes';
import { edit, index as adminFrameworks } from '@/routes/admin/frameworks';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Admin', href: adminFrameworks() },
        ],
    },
});

defineProps<{
    frameworks: {
        id: number;
        name: string;
        slug: string;
        status: string;
        renderer: string;
        is_featured: boolean;
        estimated_minutes: number | null;
    }[];
}>();
</script>

<template>
    <Head title="Admin framework" />
    <div class="space-y-6 p-4 md:p-6">
        <AdminNav />
        <h1 class="text-2xl font-semibold">Framework CMS</h1>
        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left">
                    <tr>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Renderer</th>
                        <th class="p-3">Menit</th>
                        <th class="p-3" />
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="framework in frameworks"
                        :key="framework.slug"
                        class="border-t"
                    >
                        <td class="p-3">{{ framework.name }}</td>
                        <td class="p-3">
                            <Badge variant="outline">{{
                                framework.status
                            }}</Badge>
                        </td>
                        <td class="p-3">{{ framework.renderer }}</td>
                        <td class="p-3">{{ framework.estimated_minutes }}</td>
                        <td class="p-3">
                            <Link
                                class="text-primary underline"
                                :href="edit(framework.slug)"
                            >
                                Ubah
                            </Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
