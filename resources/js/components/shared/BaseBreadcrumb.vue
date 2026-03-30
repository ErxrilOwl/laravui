<!-- src/components/shared/BreadcrumbComp.vue -->
<script setup lang="ts">
import {
  Breadcrumb,
  BreadcrumbList,
  BreadcrumbItem,
  BreadcrumbLink,
  BreadcrumbSeparator,
} from '@/components/ui/breadcrumb'

import breadcrumbBg from '@/assets/images/breadcrumbs/users.svg'
import Card from '../ui/card/Card.vue';
import { Link } from '@inertiajs/vue3';
import type { BreadcrumbItem as BreadcrumbItemType } from '@/types';

defineProps<{
  title: string
  breadcrumbs: BreadcrumbItemType[],
  bgImg?: string
}>()
</script>

<template>
  <Card class="relative mb-4 py-4 px-6 bg-lightsecondary dark:bg-darkinfo rounded-md overflow-hidden border-none !shadow-none dark:!shadow-none">
    <div class="flex items-center justify-between gap-6 relative">
      <!-- Left: Title + Breadcrumbs -->
      <div>
        <h4 class="font-semibold text-xl text-dark dark:text-white mb-2">
          {{ title }}
        </h4>

        <!-- Breadcrumbs -->
        <Breadcrumb>
          <BreadcrumbList class="flex items-center whitespace-nowrap">

            <!-- Dynamic Breadcrumbs -->
            <template v-for="(item, index) in breadcrumbs" :key="index">
              <BreadcrumbItem>
                <BreadcrumbLink v-if="index < breadcrumbs.length - 1" as-child>
                  <Link
                    :href="item.href"
                    class="text-sm text-link dark:text-darklink hover:underline"
                  >
                    {{ item.title }}
                  </Link>
                </BreadcrumbLink>
                <span v-else class="text-sm text-link dark:text-darklink font-medium">
                  {{ item.title }}
                </span>
              </BreadcrumbItem>
              <BreadcrumbSeparator v-if="index < breadcrumbs.length - 1" class="mx-2.5" />
            </template>
          </BreadcrumbList>
        </Breadcrumb>
      </div>

      <!-- Right: Background image -->
      <div class="absolute -top-2 right-0 max-h-[140px] max-w-[140px]">
        <img :src="bgImg ? bgImg : breadcrumbBg" alt="Breadcrumb background" class="h-full w-full object-contain" />
      </div>
    </div>
</Card>
</template>
