<script setup lang="ts">
import type { Invoice } from '~/types/invoice'

const router = useRouter()

const close = () => {
  router.push('/invoices')
}

const handleCreated = (invoice: Invoice) => {
  router.push(`/invoices/${invoice.id}`)
}
</script>

<template>
  <div class="relative min-h-screen">
    <InvoiceDashboard />

    <div
      class="fixed inset-0 z-40 bg-black/10 backdrop-blur-sm"
      @click="close"
    />

    <InvoiceCreateDrawer
      @close="close"
      @created="handleCreated"
    />
  </div>
</template>
