<script setup lang="ts">
import { HTMLAttributes, onMounted, onUnmounted } from 'vue';
import { notificationVariants, NotificationVariants } from '.';
import { cn } from '@/lib/utils';
import { ref } from 'vue';
import { XIcon } from 'lucide-vue-next'

interface Props {
    variant: NotificationVariants['variant'],
    class?: HTMLAttributes['class'],
    duration?: number
};

const props = withDefaults(defineProps<Props>(), {
    duration: 3000
});

const isVisible = ref(true);
const timer = ref<any>(null);

const hideNotification = () => {
    isVisible.value = false;
    clearInterval(timer.value);
}

const startTimer = () => {
    timer.value = setTimeout(hideNotification, props.duration);
}

onMounted(() => {
    startTimer();
});

onUnmounted(() => {
    clearInterval(timer.value);
});
</script>

<template>
    <Transition
        enter-active-class="transition ease-in-out"
        enter-from-class="opacity-0"
        leave-active-class="transition ease-in-out"
        leave-to-class="opacity-0"
    >
        <div v-if="isVisible" id="toast-success" class="absolute right-0 top-0 flex items-center w-full max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow-sm dark:text-gray-400 dark:bg-gray-800" role="alert">
            <div :class="cn(notificationVariants({ variant }), props.class)">
                <slot name="icon"></slot>
                <span class="sr-only">Icon</span>
            </div>

            <div class="ms-3 text-sm font-normal">
                <slot></slot>
            </div>
            <button @click="hideNotification" type="button" class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400
                hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100
                inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                data-dismiss-target="#toast-success" aria-label="Close">
                <span class="sr-only">Close</span>
                <XIcon class="w-3 h-3" />
            </button>
        </div>
    </Transition>
</template>
