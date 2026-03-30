<script setup lang="ts">
import { onMounted, ref } from "vue";
import simplebar from "simplebar-vue";
import { usePage } from "@inertiajs/vue3";

import { index as user_index } from '@/routes/users';
import { dashboard } from '@/routes/index';
import {
    Sidebar,
    SidebarHeader,
    SidebarContent,
    SidebarMenu,
} from "@/components/ui/sidebar";
import LayoutVerticalSidebarNavGroup from "./NavGroup/NavGroup.vue";
import LayoutVerticalSidebarNavCollapse from "./NavCollapse/NavCollapse.vue";
import LayoutVerticalSidebarNavItems from "./NavItems/NavItems.vue";
import LayoutLogo from "../logo/Logo.vue";
import { SidebarItem } from "@/types/sidebar-item";


const page = usePage();

const isHovered = ref(false);

onMounted(() => {
    const wrapper = document.querySelector(".sidebar-wrapper");
    const sidebar = document.querySelector('[data-slot="sidebar"]');

    if (!wrapper || !sidebar) return;

    let wasExpandedByHover = false;

    wrapper.addEventListener("mouseenter", () => {
        if (sidebar.getAttribute("data-state") === "collapsed") {
            sidebar.setAttribute("data-state", "expanded");
            sidebar.removeAttribute("data-collapsible");
            wasExpandedByHover = true;
            isHovered.value = true;
        }
    });

    wrapper.addEventListener("mouseleave", () => {
        if (wasExpandedByHover) {
            sidebar.setAttribute("data-state", "collapsed");
            sidebar.setAttribute("data-collapsible", "icon");
            wasExpandedByHover = false;
            isHovered.value = false;
        }
    });
});


const defaultIndex = () => {
    return {
        title: "Dashboard",
        icon: "chart-linear",
        to: dashboard(),
    }
}

const sidebarItems = ref<SidebarItem[]>([
    defaultIndex()
]);

if (page.props.auth.user.is_admin) {
    sidebarItems.value.push({ header: "Admin" },)

    sidebarItems.value.push({
        title: 'Users',
        to: user_index(),
        icon: "users-group-rounded-outline"
    });
}



</script>

<template>
    <Sidebar data-slot="sidebar" collapsible="icon" class="sidebar  bg-card pb-6"
    :class="{ 'shadow-sm z-[41] fixed': isHovered }" side="left">
    <!-- Brand Logo -->
    <SidebarHeader class="pt-6 pb-5 relative whitespace-nowrap">
        <LayoutLogo />
    </SidebarHeader>

    <!-- Sidebar Content -->
    <SidebarContent class="overflow-hidden">
        <simplebar class="h-[calc(100vh_-_100px)]">
            <SidebarMenu>
                <!---Menu Loop -->
                <template v-for="item in sidebarItems" :key="item.title">
                    <!--If Has Caption-->
                    <LayoutVerticalSidebarNavGroup v-if="item.header" :item="item" />
                    <!---If Has Child -->
                    <LayoutVerticalSidebarNavCollapse :item="item" :level="0" v-else-if="item.children" />

                    <LayoutVerticalSidebarNavItems v-else :item="item" />
                </template>
                <!---Menu Loop End-->
            </SidebarMenu>
        </simplebar>
    </SidebarContent>
</Sidebar>
</template>
