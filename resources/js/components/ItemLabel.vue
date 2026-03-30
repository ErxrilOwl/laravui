<script setup lang="ts">
    const props = defineProps({
        title: String
    })
</script>

<template>
    <div class="flex flex-col mb-1">
        <span class="text-xs text-gray-500 dark:text-neutral-500">{{ props.title }}</span>
        <div class="flex items-center gap-x-1.5">

        <span class="font-medium text-xs text-gray-800 dark:text-neutral-200">
            <slot />
        </span>
        </div>
    </div>
</template>
