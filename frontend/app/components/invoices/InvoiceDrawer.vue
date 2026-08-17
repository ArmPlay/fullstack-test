<script setup lang="ts">
import type { Invoice } from '~/types/invoice'

const props = defineProps<{
  invoice: Invoice | null
  loading: boolean
  error: string | null
}>()

const emit = defineEmits<{
  close: []
  updated: [invoice: Invoice]
}>()

const formatDate = (date: string) => {
  return new Intl.DateTimeFormat('uk-UA', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  }).format(new Date(date))
}

const formatDateTime = (date: string) => {
  return new Intl.DateTimeFormat('uk-UA', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  }).format(new Date(date))
}

const formatAmount = (
  amount: string,
  currency: string,
) => {
  return new Intl.NumberFormat('uk-UA', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(Number(amount)) + ` ${currency}`
}

const statusConfig = {
  pending: {
    label: 'Pending',
    classes: 'bg-amber-50 text-amber-700 ring-amber-200',
  },
  approved: {
    label: 'Approved',
    classes: 'bg-emerald-50 text-emerald-700 ring-emerald-200',
  },
  rejected: {
    label: 'Rejected',
    classes: 'bg-red-50 text-red-700 ring-red-200',
  },
} as const

const handleUpdated = (updatedInvoice: Invoice) => {
  emit('updated', updatedInvoice)
}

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
      class="z-50 flex shrink-0 items-center justify-between border-b border-gray-200 px-6 py-5"
    >
      <div>
        <div
          v-if="invoice"
          class="flex items-center gap-2"
        >
          <h2 class="text-lg font-semibold">
            {{ invoice.number }}
          </h2>

          <span
            class="rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset"
            :class="statusConfig[invoice.status].classes"
          >
            {{ statusConfig[invoice.status].label }}
          </span>
        </div>

        <p
          v-if="invoice"
          class="mt-1 text-sm text-gray-500"
        >
          {{ invoice.supplier_name }}
        </p>

        <p
          v-else
          class="text-lg font-semibold"
        >
          Invoice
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

    <div class="z-50 flex-1 overflow-y-auto">
      <div
        v-if="loading"
        class="flex h-full items-center justify-center p-8"
      >
        <p class="text-sm text-gray-500">
          Loading invoice...
        </p>
      </div>

      <div
        v-else-if="error"
        class="p-6"
      >
        <div class="rounded-lg border border-red-200 bg-red-50 p-4">
          <p class="text-sm font-medium text-red-800">
            {{ error }}
          </p>
        </div>
      </div>

      <div
        v-else-if="invoice"
        class="space-y-6 p-6"
      >
        <section>
          <h3 class="mb-4 text-sm font-semibold text-gray-900">
            General information
          </h3>

          <div
            class="grid grid-cols-2 gap-x-6 gap-y-5 rounded-xl border border-gray-200 p-5"
          >
            <div>
              <p class="text-xs text-gray-400">
                Supplier
              </p>

              <p class="mt-1 text-sm font-medium">
                {{ invoice.supplier_name }}
              </p>
            </div>

            <div>
              <p class="text-xs text-gray-400">
                Tax ID
              </p>

              <p class="mt-1 text-sm font-medium">
                {{ invoice.supplier_tax_id }}
              </p>
            </div>

            <div>
              <p class="text-xs text-gray-400">
                Issue date
              </p>

              <p class="mt-1 text-sm font-medium">
                {{ formatDate(invoice.issue_date) }}
              </p>
            </div>

            <div>
              <p class="text-xs text-gray-400">
                Due date
              </p>

              <p class="mt-1 text-sm font-medium">
                {{ formatDate(invoice.due_date) }}
              </p>
            </div>

            <div>
              <p class="text-xs text-gray-400">
                Currency
              </p>

              <p class="mt-1 text-sm font-medium">
                {{ invoice.currency }}
              </p>
            </div>

            <div>
              <p class="text-xs text-gray-400">
                Last updated
              </p>

              <p class="mt-1 text-sm font-medium">
                {{ formatDateTime(invoice.updated_at) }}
              </p>
            </div>
          </div>
        </section>

        <section>
          <h3 class="mb-4 text-sm font-semibold text-gray-900">
            Financial information
          </h3>

          <div class="rounded-xl border border-gray-200 p-5">
            <div class="flex justify-between py-3">
              <span class="text-sm text-gray-500">
                Net amount
              </span>

              <span class="text-sm font-medium">
                {{ formatAmount(invoice.net_amount, invoice.currency) }}
              </span>
            </div>

            <div class="flex justify-between py-3">
              <span class="text-sm text-gray-500">
                VAT
              </span>

              <span class="text-sm font-medium">
                {{ formatAmount(invoice.vat_amount, invoice.currency) }}
              </span>
            </div>

            <div
              class="mt-2 flex justify-between border-t border-gray-200 pt-4"
            >
              <span class="font-semibold">
                Gross amount
              </span>

              <span class="font-semibold">
                {{ formatAmount(invoice.gross_amount, invoice.currency) }}
              </span>
            </div>
          </div>
        </section>

        <InvoiceEditForm
          :invoice="invoice"
          @updated="handleUpdated"
        />
      </div>
    </div>
  </aside>
</template>
