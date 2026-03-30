<script setup lang="ts">
import { Head, Form, useForm, usePage, router } from '@inertiajs/vue3';
import { BreadcrumbItem } from '@/types';
import {
    index as index_route,
    create as create_route,
    store as store_route,
    update as update_route
} from '@/routes/users';
import FullLayout from '@/layouts/FullLayout.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Card, CardContent } from '@/components/ui/card';
import { saveAs } from 'file-saver';
import { toast } from '@/stores/toast';
import { onMounted, ref } from 'vue';
import BaseBreadcrumb from '@/components/shared/BaseBreadcrumb.vue';
import VueSelect from 'vue3-select-component';

const page = usePage();

const props = defineProps({
    user: Object,
    isEdit: Boolean,
    roles: Array<any>
})

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'User',
        href: index_route(),
    },
    {
        title: props.isEdit ? 'Update User' : 'Add User',
        href: create_route(),
    }
];

const userForm = useForm({
    first_name: props.user?.first_name ?? '',
    last_name: props.user?.last_name ?? '',
    email: props.user?.email ?? '',
    role: props.user?.roles && props.user?.roles.length ? props.user?.roles[0].id : '',
    password: ''
})

const user = ref(props.user);

const onSubmit = () => {
    if (props.isEdit) {
        userForm.put(update_route(props.user?.id).url, {
            onSuccess: () => {
                router.get(index_route().url);
            }
        });
    } else {
        userForm.post(store_route().url, {
            preserveScroll: false,
            onSuccess: (result: any) => {
                userForm.resetAndClearErrors();
                toast.success(result.props.status, 4000);
                if (result.props.email && result.props.default_password) {
                    savePasswordToFile(result.props.email, result.props.default_password);
                }
            }
        });
    }
}

const savePasswordToFile = (email: string, password: string) => {
    const blob = new Blob([`Email: ${email}\nPassword: ${password}`], { type: 'text/plain;charset=utf-8' });
    saveAs(blob, `def-pass-${email}.txt`);
};

onMounted(() => {
    toast.success('test', 4000);
})
</script>

<template>
    <Head :title="props.isEdit ? 'Update User' : 'Add User'" />

    <FullLayout>
        <BaseBreadcrumb title="User List" :breadcrumbs="breadcrumbs"/>

        <div class="flex flex-col space-y-6">
            <Card>
                <CardContent class="flex flex-col space-y-6">
                    <HeadingSmall title="" description="Fill the required fields (*)" />

                    <Form @submit.prevent="onSubmit" class="space-y-6">
                        <div class="grid grid-cols-2 gap-2">
                            <div class="flex flex-col items-start">
                                <Label :required="true" for="first_name">First Name</Label>
                                <Input
                                    v-model="userForm.first_name"
                                    id="first_name"
                                    class="mt-1 block w-full"
                                    name="first_name"
                                    :default-value="user?.first_name"
                                    required
                                    autocomplete="first_name"
                                />
                                <InputError class="mt-2" :message="page.props.errors.first_name" />
                            </div>
                            <div class="flex flex-col items-start">
                                <Label :required="true" for="last_name">Last Name</Label>
                                <Input
                                    v-model="userForm.last_name"
                                    id="last_name"
                                    class="mt-1 block w-full"
                                    name="last_name"
                                    :default-value="user?.last_name"
                                    required
                                    autocomplete="last_name"
                                />
                                <InputError class="mt-2" :message="page.props.errors.last_name" />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div class="flex flex-col items-start">
                                <Label :required="true" for="email">Email</Label>
                                <Input
                                    v-model="userForm.email"
                                    id="email"
                                    type="email"
                                    class="mt-1 block w-full"
                                    name="email"
                                    :default-value="user?.email"
                                    required
                                    autocomplete="email"
                                />
                                <InputError class="mt-2" :message="page.props.errors.email" />
                            </div>

                            <div class="flex flex-col items-start">
                                <Label :required="true" for="role">Role</Label>
                                <VueSelect
                                    class="mt-1"
                                    v-model="userForm.role"
                                    name="role"
                                    :options="props.roles ?? []"
                                    :get-option-value="option => option.label"
                                    placeholder="Select Role"
                                />
                                <InputError class="mt-2" :message="page.props.errors.role" />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div class="flex flex-col items-start" v-if="isEdit">
                                <Label for="password">Password</Label>
                                <Input
                                    v-model="userForm.password"
                                    type="password"
                                    id="password"
                                    class="mt-1 block w-full"
                                    name="password"
                                    :default-value="user?.password"
                                    placeholder="********"
                                />
                                <InputError class="mt-2" :message="page.props.errors.password" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <Button class="w-1/6" :disabled="userForm.processing">Save</Button>
                        </div>
                    </Form>
                </CardContent>
            </Card>
        </div>
    </FullLayout>
</template>
