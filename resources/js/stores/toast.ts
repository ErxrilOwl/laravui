import { ref } from 'vue';

type ToastVariant = 'success' | 'error' | 'warning' | 'info';

export interface ToastMessage {
    id: number;
    message: string;
    variant: ToastVariant;
    duration?: number;
}

const toasts = ref<ToastMessage[]>([]);

let idCounter = 0;

function addToast(message: string, variant: ToastVariant = 'info', duration = 3000) {
  const id = ++idCounter;
  toasts.value.push({ id, message, variant, duration });

  setTimeout(() => {
    removeToast(id);
  }, duration);
}

function removeToast(id: number) {
  toasts.value = toasts.value.filter((toast) => toast.id !== id);
}

export const toast = {
  success: (msg: string, duration?: number) => addToast(msg, 'success', duration),
  error: (msg: string, duration?: number) => addToast(msg, 'error', duration),
  info: (msg: string, duration?: number) => addToast(msg, 'info', duration),
};

export { toasts };
