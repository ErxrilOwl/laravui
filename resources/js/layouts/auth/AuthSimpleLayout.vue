<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes';
import { Link } from '@inertiajs/vue3';

const appName = import.meta.env.VITE_APP_NAME || 'Laravui';;

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="flex min-h-svh flex-col items-center justify-center gap-6 bg-background p-6 md:p-10">
        <div class="w-full max-w-sm">
            <div class="flex flex-col gap-8">
                <div class="flex flex-col items-center gap-4">
                    <Link :href="home()" class="flex flex-col items-center gap-2 font-medium">
                        <div class="mb-1 flex h-25 w-25 items-center justify-center rounded-md">
                            <AppLogoIcon class="size-25 fill-current text-[var(--foreground)] dark:text-white" />
                        </div>
                        <span class="text-xl text-indigo-700 dark:text-white font-bold">{{ appName }}</span>
                    </Link>
                    <div class="space-y-1 text-center mt-2">
                        <h1 class="text-md font-medium">{{ title }}</h1>
                    </div>
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>
