<script setup lang="ts">
import {
  DropdownMenu,
  DropdownMenuTrigger,
  DropdownMenuContent,
} from "@/components/ui/dropdown-menu";
import { Button } from "@/components/ui/button";

import { Icon } from "@iconify/vue";
import SimpleBar from "simplebar-vue";
import { Link, router, usePage } from "@inertiajs/vue3";

import { edit } from '@/routes/profile';
import { logout } from '@/routes';
import { computed } from "vue";

const currentUser = computed(() => usePage().props.auth.user);

const profileDD: any[] = [
  {
    title: "My Profile",
    subtitle: "Account settings",
    to: edit(),
    img: "tabler:user",
  }
];

const handleLogout = () => {
    router.flushAll();
};

</script>

<template>
  <div class="relative group/menu ps-4">
    <DropdownMenu>
      <!-- Trigger -->
      <DropdownMenuTrigger as-child>
        <div class="hover:text-primary hover:bg-lightprimary p-1 rounded-full flex justify-center items-center cursor-pointer group-hover/menu:bg-lightprimary group-hover/menu:text-primary transition">
          <span class="bg-primary flex items-center justify-center rounded-full w-8 h-8 relative">
            <span class="text-white font-bold">{{ currentUser?.full_name[0] }}</span>
          </span>
        </div>
      </DropdownMenuTrigger>

      <!-- Content -->
      <DropdownMenuContent class="w-screen sm:w-[200px] py-6 rounded-sm">

        <!-- Scrollable Items -->
        <SimpleBar>
          <div>
            <Link v-for="(item, index) in profileDD" :key="index"
              class="px-4 py-2 flex items-center group hover:bg-lightprimary cursor-pointer"
              :href="item.to">

              <div class="w-full ">
                <div class="ps-0 flex items-center gap-3 w-full ">
                  <Icon :icon="item.img" class="text-lg text-ld  group-hover:text-primary" />
                  <div class="w-3/4 ">
                    <h5 class="mb-0 text-sm text-ld group-hover:text-primary font-normal">
                      {{ item.title }}
                    </h5>
                  </div>
                </div>
              </div>
            </Link>
          </div>
        </SimpleBar>

        <!-- Logout -->
        <div class="pt-2 px-4">

            <Link class="block w-full" :href="logout()" @click="handleLogout" as="button">
                <Button variant="outline" class="w-full">Logout</Button>
            </Link>
        </div>
      </DropdownMenuContent>
    </DropdownMenu>
  </div>
</template>
