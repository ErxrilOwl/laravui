<script setup lang="ts">
import { ChevronLeftIcon, ChevronRightIcon } from 'lucide-vue-next';
import { Pagination } from '@/types/ui';
import { PropType } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    pagination: {
        type: Object as PropType<Pagination>,
        required: true
    }
});

</script>

<template>
  <div class="flex items-center justify-between border-t border-white/10 px-4 py-3 sm:px-6">
    <div class="flex flex-1 justify-between sm:hidden">
      <Link href="#" class="relative inline-flex items-center rounded-md border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-gray-800 hover:bg-white/10">Previous</Link>
      <Link href="#" class="relative ml-3 inline-flex items-center rounded-md border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-gray-800 hover:bg-white/10">Next</Link>
    </div>
    <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
      <div>
        <p class="text-sm text-gray-500">
          Showing
          {{ ' ' }}
          <span class="font-medium">{{ pagination.from }}</span>
          {{ ' ' }}
          to
          {{ ' ' }}
          <span class="font-medium">{{ pagination.to }}</span>
          {{ ' ' }}
          of
          {{ ' ' }}
          <span class="font-medium">{{ pagination.total }}</span>
          {{ ' ' }}
          results
        </p>
      </div>
      <div>
        <nav class="isolate inline-flex -space-x-px rounded-md" aria-label="Pagination">
            <template v-for="(link, idx) in pagination.links" :key="link.label">
                <Link
                    v-if="idx === 0"
                    preserve-scroll
                    :href="link.url ?? ''"
                    class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-600
                        inset-ring inset-ring-gray-200 hover:bg-white/5 focus:z-20 focus:outline-offset-0"
                >
                    <span class="sr-only">Previous</span>
                    <ChevronLeftIcon class="size-5" aria-hidden="true" />
                </Link>
                <Link
                    v-else-if="idx === pagination.links.length - 1"
                    preserve-scroll
                    :href="link.url ?? ''"
                    class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-600
                        inset-ring inset-ring-gray-200 hover:bg-white/5 focus:z-20 focus:outline-offset-0"
                >
                    <span class="sr-only">Next</span>
                    <ChevronRightIcon class="size-5" aria-hidden="true" />
                </Link>
                <Link
                    v-else
                    preserve-scroll
                    :href="link.url ?? ''"
                    v-html="link.label"
                    class="relative inline-flex items-center px-4 py-2 text-sm font-semibold
                        text-gray-800 inset-ring inset-ring-gray-200 focus:z-20"
                    :class="{ 'bg-indigo-700 text-white focus-visible:outline-indigo-700' : link.active, 'hover:bg-white/5 focus:outline-offset-0': !link.active }"
                />
            </template>
        </nav>
      </div>
    </div>
  </div>
</template>
