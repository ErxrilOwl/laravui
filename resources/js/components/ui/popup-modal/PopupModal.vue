<script setup lang="ts">
import { cn } from '@/lib/utils';
import { PopupModalVariants, popupModalVariants } from '.';
import { XIcon } from 'lucide-vue-next';


interface Props {
    modelValue: boolean;
    confirmText?: string;
    cancelText?: string;
    variant: PopupModalVariants['variant']
}

const props = withDefaults(defineProps<Props>(), {
    confirmText: 'Confirm',
    cancelText: 'Cancel'
})

const emit = defineEmits(['update:modelValue', 'cancel', 'confirm']);

const cancel = () => {
    emit('update:modelValue', false);
    emit('cancel')
}
</script>

<template>
    <div v-if="props.modelValue" id="popup-modal" tabindex="-1" class=" overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-full max-h-full">
        <div class="flex w-full h-full justify-center items-center bg-gray-700/50">
            <div class="relative p-4 w-full max-w-lg max-h-full">
                <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700 pt-4">
                    <button
                      @click="cancel"
                      type="button"
                      class="absolute cursor-pointer top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                      data-modal-hide="popup-modal">
                        <XIcon class="w-3 h-3" />
                        <span class="sr-only">Close modal</span>
                    </button>
                    <div class="p-4 md:p-5">
                        <div class="mb-2">
                            <slot />
                        </div>
                        <div class="flex justify-end gap-2">
                            <button
                                v-if="confirmText"
                                @click="emit('confirm')"
                                data-modal-hide="popup-modal"
                                type="button"
                                :class="cn(popupModalVariants({ variant }))">
                                {{ confirmText }}
                            </button>
                            <button
                            v-if="cancelText"
                            @click="cancel"
                            data-modal-hide="popup-modal"
                            type="button"
                            class="py-2.5 px-5 cursor-pointer text-sm font-medium text-gray-900 focus:outline-none bg-white
                                rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-indigo-700
                                focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700
                                dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white
                                dark:hover:bg-gray-700">
                                {{ cancelText }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
