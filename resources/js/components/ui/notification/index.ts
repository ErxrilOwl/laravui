import { cva, type VariantProps } from "class-variance-authority";

export { default as Notification } from './Notification.vue';

export const notificationVariants = cva(
    'inline-flex items-center justify-center shrink-0 w-8 h-8 rounded-lg'
, {
    variants: {
        variant: {
            success: 'text-green-500 bg-green-100 dark:bg-green-800 dark:text-green-200',
            error: 'text-red-500 bg-red-100 dark:bg-red-800 dark:text-red-200',
            warning: 'text-orange-500 bg-orange-100 dark:bg-orange-700 dark:text-orange-200',
            info: 'text-indigo-500 bg-indigo-100 dark:bg-indigo-700 dark:text-indigo-200'
        }
    },
    defaultVariants: {
        variant: 'success'
    }
});

export type NotificationVariants = VariantProps<typeof notificationVariants>
