import { cva, VariantProps } from 'class-variance-authority';

export { default as PopupModal } from './PopupModal.vue';

export const popupModalVariants = cva(
    'font-medium cursor-pointer rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center',
    {
        variants: {
            variant: {
                success: 'text-white bg-green-600 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800',
                error: 'text-white bg-destructive/90 bg-destructive focus:ring-4 focus:outline-none focus-visible:ring-destructive/20 dark:focus-visible:ring-destructive/40 dark:bg-destructive/60',
                warning: 'text-white bg-orange-600 hover:bg-orange-800 focus:ring-4 focus:outline-none focus:ring-orange-300 dark:focus:ring-orange-800',
                info: 'text-white bg-indigo-600 hover:bg-indigo-800 focus:ring-4 focus:outline-none focus:ring-indigo-300 dark:focus:ring-indigo-800'
            }
        },
        defaultVariants: {
            variant: 'info'
        }
    }
)

export type PopupModalVariants = VariantProps<typeof popupModalVariants>;
