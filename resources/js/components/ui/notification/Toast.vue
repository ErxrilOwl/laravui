<script setup lang="ts">
import { toasts } from '@/stores/toast';
import { TransitionGroup } from 'vue';
import { notificationVariants } from '.';
import { cn } from '@/lib/utils';
import { XIcon, CheckCircleIcon, XCircleIcon, InfoIcon, TriangleAlertIcon  } from 'lucide-vue-next';

const handleClose = (id: number) => {
  toasts.value = toasts.value.filter(toast => toast.id !== id);
};
</script>

<template>
  <div class="absolute right-0 top-0 z-9999 p-2">
    <TransitionGroup name="fade" tag="div">
      <div
        v-for="toast in toasts"
        :key="toast.id"
        class="flex items-center mb-2 p-4 text-sm font-normal text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800"
      >
        <div :class="cn(notificationVariants({ variant: toast.variant }))">
            <CheckCircleIcon class="w-3 h-3" v-if="toast.variant === 'success'" />
            <XCircleIcon class="w-3 h-3" v-if="toast.variant === 'error'" />
            <TriangleAlertIcon class="w-3 h-3" v-if="toast.variant === 'warning'" />
            <InfoIcon class="w-3 h-3" v-if="toast.variant === 'info'" />
            <span class="sr-only">Icon</span>
        </div>

        <div class="ms-3 text-sm font-normal">
            {{ toast.message }}
        </div>
        <button @click="handleClose(toast.id)" type="button" class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400
            hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100
            inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
            data-dismiss-target="#toast-success" aria-label="Close">
            <span class="sr-only">Close</span>
            <XIcon class="w-3 h-3" />
        </button>
      </div>
    </TransitionGroup>
  </div>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
