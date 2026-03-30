<script setup lang="ts">
import axios from 'axios';
import { DropdownMenu, DropdownMenuTrigger, DropdownMenuContent } from '@/components/ui/dropdown-menu';
import SimpleBar  from 'simplebar-vue'
import { Icon } from '@iconify/vue';
import { onMounted, ref } from 'vue';

const getNotificationText = (notification: any) => {
    const action = notification.type.replace('_', ' ');
    let notifStr = ``;

    if (action === 'assign') {
        notifStr += action + `s for
            <span class="font-medium text-sm text-gray-800 dark:text-white/90">
                ${notification.data.name}
            </span>`
    } else {
        notifStr += action + ` to ${notification.data.status} for
            <span class="font-medium text-sm text-gray-800 dark:text-white/90">
                ${notification.data.name}
            </span>`
    }

    return notifStr;
}

const handleItemClick = (notification: any) => {
    axios.put('/web-api/notifications', {
        ids: [notification.id],
        read: 1
    }).then(() => {

    })
}

const notifications = ref<any[]>([]);

onMounted(() => {
    axios.get('/web-api/notifications/list')
        .then(res => {
            notifications.value = res.data;
        })
        .catch((err: any) => {
            console.log(err);
            notifications.value = [];
        })
});

</script>

<template>
  <div  class="relative group/menu px-4 ">
    <!-- Dropdown Trigger -->
    <DropdownMenu>
      <DropdownMenuTrigger as-child>
        <div class="relative">
          <span
            class="relative after:absolute after:w-10 after:h-10 after:rounded-full hover:text-primary after:-top-1/2 hover:after:bg-lightprimary text-link dark:text-darklink rounded-full flex justify-center items-center cursor-pointer group-hover/menu:after:bg-lightprimary group-hover/menu:text-primary"
          >
            <Icon icon="tabler:bell-ringing" height="20" />
          </span>
          <span v-if="notifications && notifications.length" class="absolute -top-[5px] -end-[6px] h-2 w-2 bg-primary rounded-full"></span>
        </div>
      </DropdownMenuTrigger>

      <!-- Dropdown Content -->
      <DropdownMenuContent class="w-screen sm:w-[500px] py-6 rounded-md shadow-lg z-50 ">
        <!-- Header -->
        <div class="flex items-center px-6 justify-between rtl:flex-row-reverse rtl:text-end">
          <h3 class="text-lg font-semibold text-ld ">Notifications</h3>
        </div>

        <!-- Scrollable Items -->
        <SimpleBar class="max-h-80 mt-3">
          <div>
            <div
              v-for="(item, index) in notifications"
              :key="index"
              class="rtl:flex-row-reverse rtl:text-end px-6 py-3 flex justify-between items-center bg-hover group/link w-full cursor-pointer hover:bg-lightprimary"
              @click="handleItemClick(item)"
            >
               <div class="flex items-center relative">
                <span :class="item.read ? 'bg-gray-400' : 'bg-indigo-600'" class="w-1 h-1 block absolute top-0 left-0 rounded-full"></span>
                    <div class="ps-2">
                        <h5 class="mb-1 text-sm  group-hover/link:text-primary">
                            {{item?.data?.from}}
                        </h5>
                        <span class="text-xs block text-darklink" v-html="getNotificationText(item)">
                        </span>
                    </div>
              </div>
            </div>
          </div>
        </SimpleBar>
      </DropdownMenuContent>
    </DropdownMenu>
  </div>
</template>
