<script setup lang="ts">
import { SidebarProvider } from "@/components/ui/sidebar";
import LayoutVerticalSidebar from "./vertical-sidebar/VerticalSidebar.vue";
import LayoutVerticalHeader from "./vertical-header/VerticalHeader.vue";
import Toast from "@/components/ui/notification/Toast.vue";

</script>

<template>

  <SidebarProvider>
    <div class="flex w-full min-h-screen">

      <div class="flex ">
        <LayoutVerticalSidebar />
      </div>


      <!-- Main content wrapper -->
      <div class="flex-1 min-w-0 bg-white dark:bg-dark flex flex-col">
        <Toast />
        <LayoutVerticalHeader />
        <!-- Page content -->
        <main class="flex-grow">
          <div class="
              container mx-auto p-6">
            <slot />
          </div>
        </main>
      </div>
    </div>
  </SidebarProvider>

</template>
