<script setup lang="ts">
import { computed, ref } from 'vue'
import { useForm } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'

import type { Invoice } from '~/types/invoice'

const emit = defineEmits<{
  created: [invoice: Invoice]
  cancel: []
}>()

const toast = useToast()

const { createInvoice } = useInvoices()

const saving = ref(false)

const schema = toTypedSchema(
  z.object({
    number: z
      .string()
      .min(1, 'Invoice number is required'),

    supplier_name: z
      .string()
      .min(1, 'Supplier name is required'),

    supplier_tax_id: z
      .string()
      .min(1, 'Tax ID is required'),

    net_amount: z
      .number()
      .positive('Net amount must be greater than 0'),

    vat_amount: z
      .number()
      .min(0, 'VAT amount cannot be negative'),

    currency: z
      .string()
      .min(1, 'Currency is required'),

    issue_date: z
      .string()
      .min(1, 'Issue date is required'),

    due_date: z
      .string()
      .min(1, 'Due date is required'),
  })
  .refine(
    values => values.due_date >= values.issue_date,
    {
      path: ['due_date'],
      message: 'Due date cannot be before issue date',
    },
  ),
)

const {
  defineField,
  handleSubmit,
  errors,
} = useForm({
  validationSchema: schema,

  initialValues: {
    number: '',
    supplier_name: '',
    supplier_tax_id: '',
    net_amount: undefined,
    vat_amount: 0,
    currency: 'UAH',
    issue_date: new Date().toISOString().slice(0, 10),
    due_date: '',
  },
})

const [number] = defineField('number')
const [supplierName] = defineField('supplier_name')
const [supplierTaxId] = defineField('supplier_tax_id')
const [netAmount] = defineField('net_amount')
const [vatAmount] = defineField('vat_amount')
const [currency] = defineField('currency')
const [issueDate] = defineField('issue_date')
const [dueDate] = defineField('due_date')

const grossAmount = computed(() => {
  const net = Number(netAmount.value) || 0
  const vat = Number(vatAmount.value) || 0

  return net + vat
})

const formatAmount = (amount: number) => {
  return new Intl.NumberFormat('uk-UA', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(amount)
}

const onSubmit = handleSubmit(async values => {
  if (saving.value) {
    return
  }

  saving.value = true

  try {
    const invoice = await createInvoice({
      number: values.number,
      supplier_name: values.supplier_name,
      supplier_tax_id: values.supplier_tax_id,
      net_amount: values.net_amount,
      vat_amount: values.vat_amount,
      gross_amount: grossAmount.value,
      currency: values.currency,
      status: 'pending',
      issue_date: values.issue_date,
      due_date: values.due_date,
    })

    emit('created', invoice)

    toast.success('Invoice created successfully.')
  } catch (error: any) {
    console.error(error)

    toast.error(
      error?.data?.message ||
      'Failed to update invoice.',
    )
  } finally {
    saving.value = false
  }
})
</script>

<template>
  <section
    class="r bg-white shadow-sm"
  >
    <form
      class="space-y-6 p-6"
      @submit="onSubmit"
    >
      <div>
        <h3 class="mb-4 text-sm font-semibold text-gray-900">
          General information
        </h3>

        <div class="space-y-5">
          <div>
            <label
              for="number"
              class="mb-2 block text-sm font-medium text-gray-700"
            >
              Invoice number
            </label>

            <input
              id="number"
              v-model="number"
              type="text"
              placeholder="INV-2026-004"
              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm outline-none transition focus:border-gray-400"
              :class="{
                'border-red-300': errors.number,
              }"
            />

            <p
              v-if="errors.number"
              class="mt-1 text-xs text-red-600"
            >
              {{ errors.number }}
            </p>
          </div>

          <div>
            <label
              for="supplier_name"
              class="mb-2 block text-sm font-medium text-gray-700"
            >
              Supplier name
            </label>

            <input
              id="supplier_name"
              v-model="supplierName"
              type="text"
              placeholder="Monefy Ltd"
              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm outline-none transition focus:border-gray-400"
              :class="{
                'border-red-300': errors.supplier_name,
              }"
            />

            <p
              v-if="errors.supplier_name"
              class="mt-1 text-xs text-red-600"
            >
              {{ errors.supplier_name }}
            </p>
          </div>

          <div>
            <label
              for="supplier_tax_id"
              class="mb-2 block text-sm font-medium text-gray-700"
            >
              Tax ID
            </label>

            <input
              id="supplier_tax_id"
              v-model="supplierTaxId"
              type="text"
              placeholder="1234567890"
              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm outline-none transition focus:border-gray-400"
              :class="{
                'border-red-300': errors.supplier_tax_id,
              }"
            />

            <p
              v-if="errors.supplier_tax_id"
              class="mt-1 text-xs text-red-600"
            >
              {{ errors.supplier_tax_id }}
            </p>
          </div>
        </div>
      </div>

      <div>
        <h3 class="mb-4 text-sm font-semibold text-gray-900">
          Financial information
        </h3>

        <div class="grid gap-5 sm:grid-cols-2">
          <div>
            <label
              for="net_amount"
              class="mb-2 block text-sm font-medium text-gray-700"
            >
              Net amount
            </label>

            <input
              id="net_amount"
              v-model.number="netAmount"
              type="number"
              min="0.01"
              step="0.01"
              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm outline-none transition focus:border-gray-400"
              :class="{
                'border-red-300': errors.net_amount,
              }"
            />

            <p
              v-if="errors.net_amount"
              class="mt-1 text-xs text-red-600"
            >
              {{ errors.net_amount }}
            </p>
          </div>

          <div>
            <label
              for="vat_amount"
              class="mb-2 block text-sm font-medium text-gray-700"
            >
              VAT amount
            </label>

            <input
              id="vat_amount"
              v-model.number="vatAmount"
              type="number"
              min="0"
              step="0.01"
              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm outline-none transition focus:border-gray-400"
              :class="{
                'border-red-300': errors.vat_amount,
              }"
            />

            <p
              v-if="errors.vat_amount"
              class="mt-1 text-xs text-red-600"
            >
              {{ errors.vat_amount }}
            </p>
          </div>

          <div>
            <label
              for="currency"
              class="mb-2 block text-sm font-medium text-gray-700"
            >
              Currency
            </label>

            <div class="border border-gray-200 pr-2.5 rounded-lg">
                <select
                  id="currency"
                  v-model="currency"
                  class="border-none w-full rounded-lg border border-gray-200 bg-white px-2.5 py-2.5 text-sm outline-none transition focus:border-gray-400 cursor-pointer"
                >
                  <option value="UAH">
                    UAH
                  </option>
    
                  <option value="EUR">
                    EUR
                  </option>
    
                  <option value="USD">
                    USD
                  </option>
                </select>
            </div>
          </div>

          <div>
            <label
              class="mb-2 block text-sm font-medium text-gray-700"
            >
              Gross amount
            </label>

            <div
              class="flex h-[42px] items-center rounded-lg border border-gray-200 bg-gray-50 px-3 text-sm font-semibold text-gray-900"
            >
              {{ formatAmount(grossAmount) }}
              {{ currency }}
            </div>

            <p class="mt-1 text-xs text-gray-400">
              Automatically calculated from net + VAT.
            </p>
          </div>
        </div>
      </div>

      <div>
        <h3 class="mb-4 text-sm font-semibold text-gray-900">
          Dates
        </h3>

        <div class="grid gap-5 sm:grid-cols-2">
          <div>
            <label
              for="issue_date"
              class="mb-2 block text-sm font-medium text-gray-700"
            >
              Issue date
            </label>

            <input
              id="issue_date"
              v-model="issueDate"
              type="date"
              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm outline-none transition focus:border-gray-400"
              :class="{
                'border-red-300': errors.issue_date,
              }"
            />

            <p
              v-if="errors.issue_date"
              class="mt-1 text-xs text-red-600"
            >
              {{ errors.issue_date }}
            </p>
          </div>

          <div>
            <label
              for="due_date"
              class="mb-2 block text-sm font-medium text-gray-700"
            >
              Due date
            </label>

            <input
              id="due_date"
              v-model="dueDate"
              type="date"
              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm outline-none transition focus:border-gray-400"
              :class="{
                'border-red-300': errors.due_date,
              }"
            />

            <p
              v-if="errors.due_date"
              class="mt-1 text-xs text-red-600"
            >
              {{ errors.due_date }}
            </p>
          </div>
        </div>
      </div>

      <div
        class="flex justify-end gap-3 border-t border-gray-100 pt-5"
      >
        <button
          type="button"
          class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 cursor-pointer"
          @click="emit('cancel')"
        >
          Cancel
        </button>

        <button
          type="submit"
          :disabled="saving"
          class="rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-gray-800 cursor-pointer disabled:cursor-not-allowed disabled:opacity-50"
        >
          {{ saving ? 'Creating...' : 'Create invoice' }}
        </button>
      </div>
    </form>
  </section>
</template>
