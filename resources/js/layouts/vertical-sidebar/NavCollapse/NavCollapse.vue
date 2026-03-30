<script setup lang="ts">
import {
  SidebarMenuItem,
  SidebarMenuButton,
  SidebarMenuSub,
  SidebarMenuSubItem,
} from "@/components/ui/sidebar";
import {
  Collapsible,
  CollapsibleTrigger,
  CollapsibleContent,
} from "@/components/ui/collapsible";
import { Icon } from "@iconify/vue";
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import LayoutVerticalSidebarNavCollapse from './NavCollapse.vue'

const props = defineProps<{ item: any; level?: number }>();

const { item } = props;
const { url: currentUrl } = usePage();

const showScanModal = ref(false);

const isActiveGroup = computed(() =>
  props.item.children?.some((child: any) =>
    currentUrl.startsWith(child.to.url)
  )
);

const isOpen = ref(isActiveGroup.value);

watch(isActiveGroup, (val) => {
  isOpen.value = val;
});
</script>

<template>

  <Collapsible class="collapse-menu group/collapsible" v-model:open="isOpen">
    <SidebarMenuItem>
      <CollapsibleTrigger asChild>
        <SidebarMenuButton
          class="flex items-center justify-between w-full px-4 py-2 cursor-pointer transition-all duration-200 ease-in-out hover:translate-x-1"
          :class="isActiveGroup ? 'bg-primary text-white' : 'text-link dark:text-darklink'">
          <div class="flex gap-3 items-center">
            <Icon :icon="'solar:' + item.icon" class="w-5 h-5" />
            <span class="navtitle whitespace-nowrap leading-5">{{ item.title }}</span>
          </div>

          <Icon icon="solar:alt-arrow-down-line-duotone" class="!h-4 !w-4 ms-auto transition-transform duration-300"
            :class="{ 'rotate-180': isOpen }" />
        </SidebarMenuButton>
      </CollapsibleTrigger>

      <CollapsibleContent class="collapse-content mt-1 transition-all duration-300 ease-in-out">
        <SidebarMenuSub class="flex flex-col px-0">
          <template v-for="(child, index) in item.children" :key="index">

            <SidebarMenuSubItem v-if="!child.children" asChild
              class="w-full transition-all duration-200 ease-in-out hover:translate-x-1 hover:bg-transparent!">

                <a
                    @click="showScanModal = true"
                    v-if="child.to == 'scan-custom'"
                    href="#"
                    class="flex text-sm items-center gap-5 w-full whitespace-nowrap cursor-pointer bg-transparent! hover:bg-transparent!"
                    :class="{
                    'text-primary ': currentUrl === child.to.url,
                    'text-link dark:text-darklink hover:text-primary': currentUrl !== child.to.url
                    }"
                >
                    <span class="size-2 rounded-full bg-transparent border dot" :class="{
                    'border-primary': currentUrl === child.to.url,
                    'border-dark dark:border-darklink': currentUrl !== child.to.url
                    }"></span>
                    {{ child.title }}
                </a>
                <Link
                    v-else
                    :href="child.to"
                    class="flex text-sm items-center gap-5 w-full whitespace-nowrap cursor-pointer bg-transparent! hover:bg-transparent!"
                    :class="{
                    'text-primary ': currentUrl === child.to.url,
                    'text-link dark:text-darklink hover:text-primary': currentUrl !== child.to.url
                    }"
                    >
                    <span class="size-2 rounded-full bg-transparent border dot" :class="{
                    'border-primary': currentUrl === child.to.url,
                    'border-dark dark:border-darklink': currentUrl !== child.to.url
                    }"></span>

                    {{ child.title }}
                </Link>

            </SidebarMenuSubItem>

            <LayoutVerticalSidebarNavCollapse v-else :item="child" :level="(props.level || 0) + 1" />
          </template>
        </SidebarMenuSub>
      </CollapsibleContent>
    </SidebarMenuItem>
  </Collapsible>
</template>
