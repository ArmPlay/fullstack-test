<script setup lang="ts">
import type { Invoice } from '~/types/invoice'

const emit = defineEmits<{
  close: []
  created: [invoice: Invoice]
}>()

const handleEscape = (event: KeyboardEvent) => {
  if (event.key === 'Escape') {
    emit('close')
  }
}

onMounted(() => {
  window.addEventListener('keydown', handleEscape)
})

onUnmounted(() => {
  window.removeEventListener('keydown', handleEscape)
})
</script>

<template>
  <aside
    class="
      fixed
      inset-y-0
      right-0
      z-50
      flex
      w-full
      flex-col
      bg-white
      shadow-2xl
      sm:w-[520px]
      lg:w-[38vw]
      lg:max-w-[620px]
    "
  >
    <header
      class="flex shrink-0 items-center justify-between border-b border-gray-200 px-6 py-5"
    >
      <div>
        <h2 class="text-lg font-semibold">
          Create invoice
        </h2>

        <p class="mt-1 text-sm text-gray-500">
          Add a new invoice
        </p>
      </div>

      <button
        type="button"
        class="flex h-9 w-9 items-center justify-center rounded-lg text-xl text-gray-400 transition hover:bg-gray-100 hover:text-gray-700 cursor-pointer"
        aria-label="Close"
        @click="emit('close')"
      >
        ×
      </button>
    </header>

    <div class="flex-1 overflow-y-auto ">
      <InvoiceCreateForm
        @created="emit('created', $event)"
        @cancel="emit('close')"
      />
    </div>
  </aside>
</template>
