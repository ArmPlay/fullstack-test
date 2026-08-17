<script setup lang="ts">
import type { InvoiceStatus } from '~/types/invoice'

const route = useRoute()

const {
  invoices,
  getInvoices,
} = useInvoices()

const loading = ref(true)
const error = ref<string | null>(null)

const search = ref('')
const selectedStatus = ref<InvoiceStatus | 'all'>('all')

const activeInvoiceId = computed(() => {
  return route.params.id as string | undefined
})

const recentlyClosedInvoiceId = ref<string | null>(null)

let highlightTimeout: ReturnType<typeof setTimeout> | null = null

const loadInvoices = async () => {
  loading.value = true
  error.value = null

  try {
    await getInvoices()
  } catch (err) {
    console.error(err)
    error.value = 'Failed to load invoices.'
  } finally {
    loading.value = false
  }
}

onMounted(loadInvoices)

watch(
  () => route.params.id,
  (newId, oldId) => {
    // Invoice closed
    if (!newId && oldId) {
      recentlyClosedInvoiceId.value = oldId as string

      if (highlightTimeout) {
        clearTimeout(highlightTimeout)
      }

      highlightTimeout = setTimeout(() => {
        recentlyClosedInvoiceId.value = null
      }, 1200)
    }
  },
)

const filteredInvoices = computed(() => {
  const query = search.value.trim().toLowerCase()

  return invoices.value.filter((invoice) => {
    const matchesSearch =
      !query ||
      invoice.number.toLowerCase().includes(query) ||
      invoice.supplier_name.toLowerCase().includes(query)

    const matchesStatus =
      selectedStatus.value === 'all' ||
      invoice.status === selectedStatus.value

    return matchesSearch && matchesStatus
  })
})

const hasActiveFilters = computed(() => {
  return (
    search.value.trim().length > 0 ||
    selectedStatus.value !== 'all'
  )
})

const statusCount = (status: InvoiceStatus) => {
  return invoices.value.filter(
    invoice => invoice.status === status,
  ).length
}

const openInvoice = (id: string) => {
  navigateTo(`/invoices/${id}`)
}

const formatDate = (date: string) => {
  return new Intl.DateTimeFormat('uk-UA', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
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

const statusConfig: Record<
  InvoiceStatus,
  {
    label: string
    classes: string
  }
> = {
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
}

const clearFilters = () => {
  search.value = ''
  selectedStatus.value = 'all'
}

onUnmounted(() => {
  if (highlightTimeout) {
    clearTimeout(highlightTimeout)
  }
})

const openCreateInvoice = () => {
  navigateTo('/invoices/create')
}
</script>

<template>
  <main class="min-h-screen bg-[#f7f7f6] px-6 py-8 text-gray-900">
    <div class="mx-auto max-w-7xl">

      <header class="mb-8 flex items-center justify-between">
        <div>
          <h1 class="text-3xl font-semibold tracking-tight">
            Invoices
          </h1>

          <p class="mt-1 text-sm text-gray-500">
            Manage and review your invoices
          </p>
        </div>

        <button
          @click="openCreateInvoice"
          type="button"
          class="inline-flex items-center gap-2 rounded-lg bg-[#d9653f] px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-[#c95733] cursor-pointer"
        >
          <span class="text-lg leading-none">+</span>
          Create Invoice
        </button>
      </header>

      <div
        v-if="loading"
        class="rounded-xl border border-gray-200 bg-white p-12 text-center shadow-sm"
      >
        <p class="text-sm text-gray-500">
          Loading invoices...
        </p>
      </div>

      <div
        v-else-if="error"
        class="rounded-xl border border-red-200 bg-red-50 p-6"
      >
        <p class="font-medium text-red-800">
          {{ error }}
        </p>

        <button
          type="button"
          class="mt-4 rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white"
          @click="loadInvoices"
        >
          Try again
        </button>
      </div>

      <template v-else>

        <section class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

          <button
            type="button"
            class="rounded-xl border bg-white p-5 text-left shadow-sm transition cursor-pointer"
            :class="
              selectedStatus === 'all'
                ? 'border-[#d9653f] ring-1 ring-[#d9653f]'
                : 'border-gray-200 hover:border-gray-300'
            "
            @click="selectedStatus = 'all'"
          >
            <div class="flex items-start justify-between">
              <div>
                <p class="text-sm text-gray-500">
                  All invoices
                </p>

                <p class="mt-2 text-3xl font-semibold">
                  {{ invoices.length }}
                </p>
              </div>

              <div
                class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-100 text-gray-600"
              >
                $
              </div>
            </div>

            <p class="mt-4 text-xs text-gray-400">
              Total documents
            </p>
          </button>

          <button
            type="button"
            class="rounded-xl border bg-white p-5 text-left shadow-sm transition cursor-pointer"
            :class="
              selectedStatus === 'pending'
                ? 'border-[#d9653f] ring-1 ring-[#d9653f]'
                : 'border-gray-200 hover:border-gray-300'
            "
            @click="selectedStatus = 'pending'"
          >
            <div class="flex items-start justify-between">
              <div>
                <p class="text-sm text-gray-500">
                  Pending
                </p>

                <p class="mt-2 text-3xl font-semibold">
                  {{ statusCount('pending') }}
                </p>
              </div>

              <div
                class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600 text-2xl"
              >
                ◷
              </div>
            </div>

            <p class="mt-4 text-xs text-gray-400">
              Awaiting approval
            </p>
          </button>

          <button
            type="button"
            class="rounded-xl border bg-white p-5 text-left shadow-sm transition cursor-pointer"
            :class="
              selectedStatus === 'approved'
                ? 'border-[#d9653f] ring-1 ring-[#d9653f]'
                : 'border-gray-200 hover:border-gray-300'
            "
            @click="selectedStatus = 'approved'"
          >
            <div class="flex items-start justify-between">
              <div>
                <p class="text-sm text-gray-500">
                  Approved
                </p>

                <p class="mt-2 text-3xl font-semibold">
                  {{ statusCount('approved') }}
                </p>
              </div>

              <div
                class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600"
              >
                ✓
              </div>
            </div>

            <p class="mt-4 text-xs text-gray-400">
              Approved invoices
            </p>
          </button>

          <button
            type="button"
            class="rounded-xl border bg-white p-5 text-left shadow-sm transition cursor-pointer"
            :class="
              selectedStatus === 'rejected'
                ? 'border-[#d9653f] ring-1 ring-[#d9653f]'
                : 'border-gray-200 hover:border-gray-300'
            "
            @click="selectedStatus = 'rejected'"
          >
            <div class="flex items-start justify-between">
              <div>
                <p class="text-sm text-gray-500">
                  Rejected
                </p>

                <p class="mt-2 text-3xl font-semibold">
                  {{ statusCount('rejected') }}
                </p>
              </div>

              <div
                class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600 text-xl"
              >
                ×
              </div>
            </div>

            <p class="mt-4 text-xs text-gray-400">
              Rejected invoices
            </p>
          </button>
        </section>

        <section
          class="mb-4 flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:flex-row"
        >
          <div class="relative flex-1">
            <span
              class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-2xl"
            >
              ⌕
            </span>

            <input
              v-model="search"
              type="search"
              placeholder="Search by invoice number or supplier..."
              class="w-full rounded-lg border border-gray-200 bg-gray-50 py-2.5 pl-9 pr-4 text-sm outline-none transition placeholder:text-gray-400 focus:border-gray-400 focus:bg-white"
            />
          </div>
          <div class="border border-gray-200 pl-1.5 pr-2.5 rounded-lg">
            <select
              v-model="selectedStatus"
              class="border-none bg-white px-1 py-2.5 text-sm text-gray-700 outline-none focus:border-gray-400 cursor-pointer"
            >
              <option value="all">
                All statuses
              </option>
  
              <option value="pending">
                Pending
              </option>
  
              <option value="approved">
                Approved
              </option>
  
              <option value="rejected">
                Rejected
              </option>
            </select>
          </div>

          <button
            v-if="search || selectedStatus !== 'all'"
            type="button"
            class="rounded-lg border border-gray-200 px-4 py-2.5 text-sm text-gray-600 transition hover:bg-gray-50 cursor-pointer"
            @click="clearFilters"
          >
            Clear
          </button>
        </section>

        <div
          class="mb-3 flex items-center justify-between px-1"
        >
          <p class="text-sm text-gray-500">
            {{ filteredInvoices.length }}
            {{ filteredInvoices.length === 1 ? 'invoice' : 'invoices' }}
          </p>
        </div>

        <div
          v-if="filteredInvoices.length === 0 && !hasActiveFilters"
          class="rounded-xl border border-gray-200 bg-white p-12 text-center shadow-sm"
        >
          <div
            class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-500"
          >
            +
          </div>

          <h2 class="font-medium">
            No invoices yet
          </h2>

          <p class="mt-1 text-sm text-gray-500">
            Create your first invoice to get started.
          </p>

          <button
            type="button"
            class="mt-5 rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-800 cursor-pointer"
            @click="openCreateInvoice"
          >
            Create invoice
          </button>
        </div>

        <div
          v-else-if="filteredInvoices.length === 0 && hasActiveFilters"
          class="rounded-xl border border-gray-200 bg-white p-12 text-center shadow-sm"
        >
          <div
            class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-500"
          >
            ⌕
          </div>

          <h2 class="font-medium">
            No invoices found
          </h2>

          <p class="mt-1 text-sm text-gray-500">
            Try changing your search or filters.
          </p>

          <button
            type="button"
            class="mt-5 text-sm font-medium text-[#d9653f] hover:underline"
            @click="clearFilters"
          >
            Clear filters
          </button>
        </div>

        <div
          v-else
          class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm"
        >
          <div class="overflow-x-auto">
            <table class="w-full min-w-[850px]">
              <thead class="border-b border-gray-200 bg-gray-50/80">
                <tr class="text-left text-xs font-medium uppercase tracking-wide text-gray-500">
                  <th class="px-6 py-4">
                    Invoice
                  </th>

                  <th class="px-6 py-4">
                    Supplier
                  </th>

                  <th class="px-6 py-4">
                    Status
                  </th>

                  <th class="px-6 py-4 text-right">
                    Amount
                  </th>

                  <th class="px-6 py-4">
                    Issue date
                  </th>

                  <th class="px-6 py-4">
                    Due date
                  </th>

                  <th class="w-12 px-4">
                  </th>
                </tr>
              </thead>

              <tbody class="divide-y divide-gray-100">
                <tr
                  v-for="invoice in filteredInvoices"
                  :key="invoice.id"
                  class="group cursor-pointer transition hover:bg-gray-50"
                  :class="
                    activeInvoiceId === invoice.id
                      ? 'bg-slate-50'
                      : recentlyClosedInvoiceId === invoice.id
                        ? 'bg-slate-50'
                        : 'hover:bg-slate-50'
                  "
                  tabindex="0"
                  @click="openInvoice(invoice.id)"
                  @keydown.enter="openInvoice(invoice.id)"
                >
                  <td class="px-6 py-4">
                    <span class="font-medium text-gray-900">
                      {{ invoice.number }}
                    </span>
                  </td>

                  <td class="px-6 py-4">
                    <div>
                      <p class="font-medium text-gray-800">
                        {{ invoice.supplier_name }}
                      </p>

                      <p class="mt-0.5 text-xs text-gray-400">
                        {{ invoice.supplier_tax_id }}
                      </p>
                    </div>
                  </td>

                  <td class="px-6 py-4">
                    <span
                      class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium ring-1 ring-inset"
                      :class="statusConfig[invoice.status].classes"
                    >
                      {{ statusConfig[invoice.status].label }}
                    </span>
                  </td>

                  <td class="px-6 py-4 text-right">
                    <span class="font-medium text-gray-900">
                      {{ formatAmount(invoice.gross_amount, invoice.currency) }}
                    </span>
                  </td>

                  <td class="px-6 py-4 text-sm text-gray-600">
                    {{ formatDate(invoice.issue_date) }}
                  </td>

                  <td class="px-6 py-4 text-sm text-gray-600">
                    {{ formatDate(invoice.due_date) }}
                  </td>

                  <td class="px-4 text-right">
                    <span
                      class="text-gray-300 transition group-hover:translate-x-0.5 group-hover:text-gray-500"
                    >
                      →
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </template>
    </div>
  </main>
</template>
