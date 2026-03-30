import { DirectiveBinding } from 'vue'

interface HTMLElementExtend extends HTMLElement {
    _clickOutsideHandler: any
}

export default {
  beforeMount(el: HTMLElementExtend, binding: DirectiveBinding) {
    const handler = (event: MouseEvent) => {
      if (el && !el.contains(event.target as Node)) {

        binding.value(event)
      }
    }

    el._clickOutsideHandler = handler

    document.addEventListener('click', handler)
  },

  unmounted(el: HTMLElementExtend) {
    if (el._clickOutsideHandler) {
      document.removeEventListener('click', el._clickOutsideHandler)
      delete el._clickOutsideHandler
    }
  }
}
