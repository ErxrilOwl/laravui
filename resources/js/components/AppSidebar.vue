<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { index as user_index } from '@/routes/users';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { UsersIcon } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';
import { useNotificationStore } from '@/composables/notification';
import { ref, watchEffect } from 'vue';

const notifStore = useNotificationStore();

const mainNavItems = ref<NavItem[]>([
    {
        title: 'Users',
        href: user_index(),
        icon: UsersIcon
    }
]);

watchEffect(() => {
    const newNav = [...mainNavItems.value];

    const notifIndex = newNav.findIndex((nav) => nav.title.toLowerCase() === 'notifications');
    newNav[notifIndex].notifCount = notifStore.unreadCount;

    mainNavItems.value = [...newNav];
});

const footerNavItems: NavItem[] = [];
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
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
