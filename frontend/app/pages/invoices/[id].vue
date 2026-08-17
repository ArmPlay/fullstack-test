<script setup lang="ts">
import type { Invoice } from '~/types/invoice'

const route = useRoute()

const { getInvoice } = useInvoices()

const invoice = ref<Invoice | null>(null)
const loading = ref(true)
const error = ref<string | null>(null)

const invoiceId = computed(() => route.params.id as string)

const loadInvoice = async () => {
  loading.value = true
  error.value = null

  try {
    invoice.value = await getInvoice(invoiceId.value)
  } catch (err: any) {
    console.error(err)

    error.value =
      err?.status === 404
        ? 'Invoice not found.'
        : 'Failed to load invoice.'
  } finally {
    loading.value = false
  }
}

const closeDrawer = () => {
  navigateTo('/invoices')
}

const handleUpdated = (updatedInvoice: Invoice) => {
  invoice.value = updatedInvoice
}

await loadInvoice()
</script>

<template>
  <InvoiceDrawer
    :invoice="invoice"
    :loading="loading"
    :error="error"
    @close="closeDrawer"
    @updated="handleUpdated"
  />
</template>
