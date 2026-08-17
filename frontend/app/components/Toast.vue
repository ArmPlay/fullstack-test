<script setup lang="ts">
const props = defineProps<{
  show: boolean
  message: string
  type?: 'success' | 'error'
}>()

const emit = defineEmits<{
  close: []
}>()
</script>

<template>
  <Transition
    enter-active-class="transition duration-200 ease-out"
    enter-from-class="translate-y-2 opacity-0"
    enter-to-class="translate-y-0 opacity-100"
    leave-active-class="transition duration-150 ease-in"
    leave-from-class="translate-y-0 opacity-100"
    leave-to-class="translate-y-2 opacity-0"
  >
    <div
      v-if="props.show"
      class="fixed bottom-6 right-6 z-[100] w-[360px] max-w-[calc(100vw-2rem)]"
    >
      <div
        class="flex items-start gap-3 rounded-xl border bg-white px-4 py-3.5 shadow-lg"
        :class="
          props.type === 'error'
            ? 'border-red-200'
            : 'border-emerald-200'
        "
      >
        <div
          class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-bold"
          :class="
            props.type === 'error'
              ? 'bg-red-100 text-red-600'
              : 'bg-emerald-100 text-emerald-600'
          "
        >
          {{ props.type === 'error' ? '!' : '✓' }}
        </div>

        <p class="flex-1 text-sm font-medium text-gray-800 pt-1">
          {{ props.message }}
        </p>

        <button
          type="button"
          class="text-lg leading-none text-gray-400 transition hover:text-gray-700"
          @click="emit('close')"
        >
          ×
        </button>
      </div>
    </div>
  </Transition>
</template>
