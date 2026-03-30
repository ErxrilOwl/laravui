<script setup lang="ts">
import { SidebarMenuItem, SidebarMenuButton } from "@/components/ui/sidebar";
import { Icon } from "@iconify/vue";
import { Badge } from "@/components/ui/badge";
import { Link, usePage } from "@inertiajs/vue3";
import { computed } from "vue";

const props = defineProps<{ item: any }>();
const { item } = props;

const { url: currentUrl } = usePage(); // Use Inertia's page data to get the current URL

// Check if the current page's URL matches the item URL
const isActive = computed(() => {
  return currentUrl === item.to.url;
});
</script>

<template>
  <SidebarMenuItem v-if="!item.children">
    <SidebarMenuButton asChild class="transition-all duration-200 ease-in-out hover:translate-x-1">

      <Link
            :href="item.to"
            class="flex items-center w-full px-4 py-2" :class="[
            isActive ? 'router-link-active bg-primary text-white shadow-md dark:shadow-none'
            : 'bg-transparent text-link dark:text-darklink'
        ]">

        <div class="flex items-center gap-3 flex-1 min-w-0">
          <div class="flex items-center justify-center shrink-0">
            <Icon :icon="'solar:' + item.icon" height="21" width="21" />
          </div>

          <div class="flex flex-col min-w-0">
            <span class="text-sm leading-5 truncate">{{ item.title }}</span>
            <span v-if="item.subCaption" class="text-xs text-muted leading-tight truncate">
              {{ item.subCaption }}
            </span>
          </div>
        </div>

        <Badge v-if="item.chip" :variant="item.chipVariant || 'default'" class="ml-5 rtl:mr-5">
          {{ item.chip }}
        </Badge>
      </Link>

    </SidebarMenuButton>
  </SidebarMenuItem>
</template>
