<script setup lang="ts">
const route = useRoute()

const isInvoiceOpen = computed(() => {
  return Boolean(route.params.id)
})

const closeInvoice = () => {
  navigateTo('/invoices')
}
</script>

<template>
  <div class="relative min-h-screen">
    <InvoiceDashboard />

    <Transition name="invoice-backdrop">
      <div
        v-if="isInvoiceOpen"
        class="fixed inset-0 z-40 bg-black/10 backdrop-blur-xs"
        @click="closeInvoice"
      />
    </Transition>
    
    <NuxtPage
      :transition="{
        name: 'invoice-drawer',
        mode: 'default',
      }"
    />
  </div>
</template>

<style>

.invoice-backdrop-enter-active,
.invoice-backdrop-leave-active {
  transition:
    opacity 300ms ease,
    backdrop-filter 300ms ease;
}

.invoice-backdrop-enter-from,
.invoice-backdrop-leave-to {
  opacity: 0;
}

.invoice-backdrop-enter-to,
.invoice-backdrop-leave-from {
  opacity: 1;
}



.invoice-drawer-enter-active,
.invoice-drawer-leave-active {
  transition:
    transform 350ms cubic-bezier(0.22, 1, 0.36, 1),
    opacity 350ms ease;
}

.invoice-drawer-enter-from,
.invoice-drawer-leave-to {
  transform: translateX(100%);
  opacity: 0;
}

.invoice-drawer-enter-to,
.invoice-drawer-leave-from {
  transform: translateX(0);
  opacity: 1;
}
</style>
