<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'

import NotificationDD from './NotificationDD.vue'
import ProfileDD from './ProfileDD.vue'
import FullLogo from '../logo/Logo.vue'
import MobileHeaderItems from './MobileHeaderItems.vue'
import ThemeToggler from '../vertical-header/ThemeToggler.vue'

import { Icon } from '@iconify/vue'
import SidebarTrigger from '@/components/ui/sidebar/SidebarTrigger.vue'
import { useSidebar } from '@/components/ui/sidebar'

// Props
defineProps({
  layoutType: {
    type: String,
    default: 'vertical'
  }
})

const { toggleSidebar } = useSidebar()
const isSticky = ref(false)
const mobileMenuActive = ref(false)

const toggleMobileMenu = () => {
  mobileMenuActive.value = !mobileMenuActive.value
}

onMounted(() => {
  const handleScroll = () => {
    isSticky.value = window.scrollY > 50;
  }

  window.addEventListener('scroll', handleScroll)

  onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll)
  })
})
</script>


<template>
  <header :class="['sticky top-0 z-20', isSticky ? 'bg-white dark:bg-dark shadow-md fixed w-full' : 'bg-transparent']">

    <!-- Main Header Container -->
    <div class="flex items-center justify-between py-4 px-2 sm:px-6">

      <!-- Left section: Sidebar toggle (for desktop only) -->
      <div class="hidden xl:flex items-center space-x-2">
        <div class="flex items-center gap-2">
          <div class="relative">

          </div>
        </div>
      </div>

      <SidebarTrigger class="xl:hidden" @click="toggleSidebar" />

      <div class="xl:hidden flex-1 flex justify-center">
        <FullLogo />
      </div>

      <!-- Right section: theme, lang, profile, menu icon -->
      <div class="flex items-center space-x-2">

        <!-- Desktop only -->
        <div class="hidden xl:flex items-center ">
            <ThemeToggler />

            <NotificationDD />

            <ProfileDD />
        </div>

        <!-- Mobile menu icon -->
        <button @click="toggleMobileMenu"
          class="xl:hidden p-2 rounded-full hover:text-primary dark:hover:text-primary relative hover:bg-lightprimary">
          <Icon icon="solar:menu-dots-bold-duotone" class="!h-5 !w-5" />
        </button>
      </div>
    </div>

    <!-- Mobile Header Menu -->
    <div v-if="mobileMenuActive" class="xl:hidden block">
      <MobileHeaderItems />
    </div>
  </header>
</template>
