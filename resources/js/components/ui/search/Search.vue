<script setup lang="ts">
import { HTMLAttributes, ref } from 'vue';
import { SearchIcon } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';

interface Props {
    value: string | undefined;
    placeholder: string;
    withFilter?: boolean;
    class?: HTMLAttributes['class']
}

const props = withDefaults(defineProps<Props>(), {
    withFilter: false
})

const emits = defineEmits(['on-search']);

const search = ref(props.value ?? '')

const onSearch = () => {
    emits('on-search', search.value);
}

const onTypeSearch = (event: Event) => {
    const input = event.target as HTMLInputElement;
    const val = input.value;

    if (val === '') onSearch();
}
</script>

<template>
    <form @submit.prevent="onSearch" class="flex items-center relative gap-1" :class="class">
        <label for="simple-search" class="sr-only">Search</label>
        <div class="relative w-full">
            <input v-model="search" @input="onTypeSearch" type="search" id="simple-search" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm
            focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2
            dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white
            dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
            :class="props.withFilter ? 'rounded rounded-l-none' : 'rounded-lg'"
            :placeholder="placeholder ?? 'Search...'" />
        </div>
        <Button @click="onSearch" variant="info">
            <SearchIcon class="w-4 h-4" />
            <span class="sr-only">Search</span>
        </Button>
    </form>
</template>
