<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import Card from '@/components/ui/card/Card.vue';
import { Form, Head } from '@inertiajs/vue3';
import Button from '@/components/ui/button/Button.vue'

import Checkbox from '@/components/ui/checkbox/Checkbox.vue'
import Label from '@/components/ui/label/Label.vue'
import { Input } from '@/components/ui/input'

import AuthenticatedSessionController from '@/actions/App/Http/Controllers/Auth/AuthenticatedSessionController';
import { LoaderCircle } from 'lucide-vue-next';
import InputError from '@/components/InputError.vue';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();


</script>

<template>
  <div class="relative overflow-hidden h-screen bg-lightprimary dark:bg-darkprimary">
    <Head title="Log in" />

    <div class="flex h-full justify-center items-center px-4">
      <Card class="md:w-[450px] w-full border-none gap-0">
        <div class=" flex items-center justify-center">
          <AppLogoIcon :class-name="'size-40 fill-current text-[var(--foreground)] dark:text-white'" />
        </div>

        <Form
            v-bind="AuthenticatedSessionController.store.form()"
            :reset-on-success="['password']"
            v-slot="{ errors, processing }"
            class="mt-6">
            <div class="mb-4">
                <div className="mb-2 block">
                    <Label for="email">Email</Label>
                </div>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    autofocus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="juandelacruz@example.com"
                    class="form-control"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="mb-4">
                <div className="mb-2 block">
                    <Label for="userpwd">Password</Label>
                </div>
                <Input
                    id="password"
                    type="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="********"
                    class="form-control" />
                <InputError :message="errors.password" />
            </div>

            <div class="flex justify-between my-5 items-center">
                <div class="flex items-center gap-2">
                    <Checkbox id="remember" name="remember" class="checkbox" />
                    <Label for="remember" class="opacity-90 font-normal cursor-pointer">
                    Remember me
                    </Label>
                </div>
            </div>
            <Button class="w-full">
                <LoaderCircle v-if="processing" class="h-4 w-4 animate-spin" />
                Sign In
            </Button>
        </Form>

        <div class="flex gap-2 text-base text-ld font-medium mt-6 items-center justify-center">
        </div>
      </Card>
    </div>
  </div>
</template>
