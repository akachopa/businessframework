<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    BookOpen,
    Building2,
    Compass,
    Files,
    GitCompare,
    Heart,
    LayoutGrid,
    Library,
    Map,
    Sparkles,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import BusinessSwitcher from '@/components/BusinessSwitcher.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarGroup,
    SidebarGroupLabel,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { index as businessesIndex } from '@/routes/businesses';
import { create as compareCreate } from '@/routes/compare';
import { index as documentsIndex } from '@/routes/documents';
import { index as examplesIndex } from '@/routes/examples';
import { index as frameworksIndex } from '@/routes/frameworks';
import { index as journeysIndex } from '@/routes/journeys';
import { index as adminFrameworks } from '@/routes/admin/frameworks';
import { index as templatesIndex } from '@/routes/templates';
import type { NavItem } from '@/types';

const page = usePage();
const current = computed(() => page.props.workspace?.currentBusiness ?? null);
const isAdmin = computed(() => page.props.auth?.isAdmin ?? false);

const mainNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [
        { title: 'Dashboard', href: dashboard(), icon: LayoutGrid },
        { title: 'Jelajahi Framework', href: frameworksIndex(), icon: Compass },
        { title: 'Journey', href: journeysIndex(), icon: Map },
        { title: 'Contoh', href: examplesIndex(), icon: BookOpen },
        { title: 'Template', href: templatesIndex(), icon: Files },
        {
            title: 'Favorit',
            href: frameworksIndex.url({ query: { status: 'favorites' } }),
            icon: Heart,
        },
        { title: 'Bisnis', href: businessesIndex(), icon: Building2 },
    ];

    if (current.value) {
        items.splice(2, 0, {
            title: 'Dokumen saya',
            href: documentsIndex(current.value.slug),
            icon: Library,
        });
        items.splice(3, 0, {
            title: 'Bandingkan',
            href: compareCreate(current.value.slug),
            icon: GitCompare,
        });
    }

    if (isAdmin.value) {
        items.push({
            title: 'Admin CMS',
            href: adminFrameworks(),
            icon: Sparkles,
        });
    }

    return items;
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
            <BusinessSwitcher
                class="mt-2 group-data-[collapsible=icon]:hidden"
            />
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
            <SidebarGroup
                v-if="page.props.workspace?.categories?.length"
                class="px-2 py-0 group-data-[collapsible=icon]:hidden"
            >
                <SidebarGroupLabel>Kategori</SidebarGroupLabel>
                <SidebarMenu>
                    <SidebarMenuItem
                        v-for="category in page.props.workspace.categories"
                        :key="category.slug"
                    >
                        <SidebarMenuButton as-child size="sm">
                            <Link
                                :href="
                                    frameworksIndex.url({
                                        query: { category: category.slug },
                                    })
                                "
                            >
                                <span>{{ category.name }}</span>
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarGroup>
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
