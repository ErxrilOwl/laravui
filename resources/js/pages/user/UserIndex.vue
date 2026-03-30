<script setup lang="ts">
import FullLayout from '@/layouts/FullLayout.vue';
import {
    DataTable,
    DataTHead,
    DataTBody,
    DataTh,
    DataTd,
    DataTr
} from '@/components/ui/table';
import Button from '@/components/ui/button/Button.vue';
import { Link, Head, router, useForm } from '@inertiajs/vue3';
import { toast } from '@/stores/toast';
import Pagination from '@/components/ui/pagination/Pagination.vue';
import { BreadcrumbItem } from '@/types';
import {
    index as index_route,
    create as create_route,
    edit as edit_route,
    destroy as destroy_route
} from '@/routes/users'
import PopupModal from '@/components/ui/popup-modal/PopupModal.vue';
import { PenBoxIcon, TrashIcon, PlusIcon, InfoIcon, RefreshCwIcon, SearchIcon } from 'lucide-vue-next';
import { onMounted, ref, watch } from 'vue';
import { formatDate } from '@/lib/utils';
import BaseBreadcrumb from '@/components/shared/BaseBreadcrumb.vue';
import Input from '@/components/ui/input/Input.vue';
import VueSelect from 'vue3-select-component';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'User',
        href: index_route()
    }
];

const props = defineProps({
    users: Object,
    user_name: String,
    role: String,
    status: String,
    roles: {
        type: Array<any>,
        default: () => []
    }
});

const showDeleteModal = ref(false);
const selectedId = ref<any>(null);

const form = useForm({
    user_name: props.user_name ?? '',
    role: props.role ?? ''
});

const onSearch = () => {
    router.get(index_route(), form.data());
}

const resetSearch = () => {
    form.reset()
    onSearch();
}

const setToDelete = (id: number) => {
    selectedId.value = id;
    showDeleteModal.value = true;
}

const onDelete = () => {
    router.delete(destroy_route(selectedId.value).url, {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(index_route(), {
                preserveScroll: true,
                only: ['user', 'status'],
            });

            showDeleteModal.value = false;
            selectedId.value = null;
        }
    });
}

watch(() => props.status, (newStatus: any) => {
    if (newStatus) {
      toast.success(newStatus);
    }
  },
  { immediate: true }
);

onMounted(() => {
    form.defaults({
        user_name: '',
        role: ''
    })
})
</script>

<template>
    <Head title="Users" />

    <FullLayout>
        <BaseBreadcrumb title="User List" :breadcrumbs="breadcrumbs"/>

        <PopupModal v-model="showDeleteModal" variant="error" @confirm="onDelete">
            <div class="text-center">
                <InfoIcon class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" />
                <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Are you sure you want to remove this user?</h3>
            </div>
        </PopupModal>

        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl py-4">
            <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                <form @submit.prevent="onSearch" class="w-full">
                    <div class="flex flex-col gap-3 md:flex-row md:items-start md:gap-2">

                        <!-- Name -->
                        <div class="w-full md:w-1/4">
                            <Input
                                class="text-xs w-full"
                                v-model="form.user_name"
                                placeholder="User name"
                            />
                            <span class="text-gray-600 mt-1 text-[0.7rem]">
                                Search name...
                            </span>
                        </div>

                        <!-- Role -->
                        <div class="w-full md:w-1/4 text-xs">
                            <VueSelect
                                v-model="form.role"
                                :options="props.roles"
                                :is-searchable="true"
                                class="w-full"
                            />
                            <span class="text-gray-600 mt-1 text-[0.7rem]">
                                Role
                            </span>
                        </div>

                        <!-- Buttons -->
                        <div class="flex flex-col gap-2 md:flex-row md:items-center">

                            <!-- Reset -->
                            <Button
                                variant="lightsecondary"
                                type="button"
                                @click="resetSearch"
                                class="w-full md:w-auto"
                            >
                                <RefreshCwIcon class="w-4 h-4" />
                            </Button>

                            <!-- Search -->
                            <Button
                                variant="info"
                                type="submit"
                                class="w-full md:w-auto"
                            >
                                <SearchIcon class="w-4 h-4" />
                                <span class="ml-1">Search</span>
                            </Button>
                        </div>
                    </div>
                </form>

                <!-- Add Button -->
                <div class="w-full md:w-auto">
                    <Link :href="create_route()" class="w-full md:w-auto">
                        <Button class="w-full md:w-auto">
                            <PlusIcon class="w-4 h-4" />
                            <span class="ml-1">Add</span>
                        </Button>
                    </Link>
                </div>
            </div>

            <div>
                <DataTable>
                    <DataTHead>
                        <DataTr>
                            <DataTh class="w-1/12">
                                <p class="font-medium text-gray-500 text-xs dark:text-gray-400">ID</p>
                            </DataTh>
                            <DataTh class="w-3/12">
                                <p class="font-medium text-gray-500 text-xs dark:text-gray-400">Name</p>
                            </DataTh>
                            <DataTh class="w-2/12">
                                <p class="font-medium text-gray-500 text-xs dark:text-gray-400">Role</p>
                            </DataTh>
                            <DataTh class="w-2/12">
                                <p class="font-medium text-gray-500 text-xs dark:text-gray-400">Last Login</p>
                            </DataTh>
                            <DataTh class="w-2/12">
                                <p class="font-medium text-gray-500 text-xs dark:text-gray-400">Joined</p>
                            </DataTh>
                            <DataTh class="w-3/12">
                                <p class="font-medium text-gray-500 text-xs dark:text-gray-400">Actions</p>
                            </DataTh>
                        </DataTr>
                    </DataTHead>
                    <DataTBody v-if="props.users?.data.length">
                        <DataTr v-for="user in props.users?.data" :key="user.code">
                            <DataTd>
                                <p class="text-gray-500 text-xs dark:text-gray-400">{{ user.id }}</p>
                            </DataTd>
                            <DataTd>
                                <p class="text-gray-500 text-xs dark:text-gray-400">{{ user.full_name }}</p>
                            </DataTd>
                            <DataTd>
                                <p class="text-gray-500 text-xs dark:text-gray-400">{{ user.role }}</p>
                            </DataTd>
                            <DataTd>
                                <p class="text-gray-500 text-xs dark:text-gray-400">{{ formatDate(user.last_active_at) }}</p>
                            </DataTd>
                            <DataTd>
                                <p class="text-gray-500 text-xs dark:text-gray-400">{{ formatDate(user.created_at) }}</p>
                            </DataTd>
                            <DataTd class="flex gap-2">
                                <Link :href="edit_route(user.id)">
                                    <Button>
                                        <PenBoxIcon class="w-4 h-4" />
                                    </Button>
                                </Link>
                                <Button @click="setToDelete(user.id)" type="button" variant="destructive">
                                    <TrashIcon class="w-4 h-4" />
                                </Button>
                            </DataTd>
                        </DataTr>
                    </DataTBody>
                    <DataTBody v-else>
                        <DataTr>
                            <DataTd :colspan="5">
                                <p class="text-gray-500 text-center text-xs dark:text-gray-400">No available users</p>
                            </DataTd>
                        </DataTr>
                    </DataTBody>
                </DataTable>
                <Pagination :pagination="props.users?.meta" />
            </div>
        </div>
    </FullLayout>
</template>
