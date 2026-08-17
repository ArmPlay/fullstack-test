<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { useForm } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'

import type { Invoice } from '~/types/invoice'

const props = defineProps<{
  invoice: Invoice
}>()

const emit = defineEmits<{
  updated: [invoice: Invoice]
}>()

const toast = useToast()

const {
  updateInvoice,
  updateInvoiceStatus,
} = useInvoices()

const saving = ref(false)
const serverError = ref<string | null>(null)

const isEditable = computed(() => {
  return props.invoice.status === 'pending'
})

const schema = toTypedSchema(
  z.object({
    net_amount: z
      .number()
      .positive('Net amount must be greater than 0'),

    vat_amount: z
      .number()
      .min(0, 'VAT amount cannot be negative'),

    due_date: z
      .string()
      .min(1, 'Due date is required')
      .refine(
        value => value >= props.invoice.issue_date.slice(0, 10),
        'Due date cannot be before issue date',
      ),
  }),
)

const {
  defineField,
  handleSubmit,
  errors,
  resetForm,
} = useForm({
  validationSchema: schema,
  initialValues: {
    net_amount: Number(props.invoice.net_amount),
    vat_amount: Number(props.invoice.vat_amount),
    due_date: props.invoice.due_date.slice(0, 10),
  },
})

const [netAmount] = defineField('net_amount')
const [vatAmount] = defineField('vat_amount')
const [dueDate] = defineField('due_date')

watch(
  () => props.invoice.id,
  () => {
    resetForm({
      values: {
        net_amount: Number(props.invoice.net_amount),
        vat_amount: Number(props.invoice.vat_amount),
        due_date: props.invoice.due_date.slice(0, 10),
      },
    })
  },
)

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

const saveAndMakeStatus = async (
  status: 'approved' | 'rejected',
) => {
  if (!isEditable.value || saving.value) {
    return
  }

  await handleSubmit(async values => {
    saving.value = true

    try {
      const updatedInvoice = await updateInvoice(
        props.invoice.id,
        {
          net_amount: values.net_amount,
          vat_amount: values.vat_amount,
          due_date: values.due_date,
        },
      )

      const statusUpdatedInvoice = await updateInvoiceStatus(
        updatedInvoice.id,
        status,
      )

      emit('updated', statusUpdatedInvoice)

      resetForm({
        values: {
          net_amount: Number(statusUpdatedInvoice.net_amount),
          vat_amount: Number(statusUpdatedInvoice.vat_amount),
          due_date: statusUpdatedInvoice.due_date.slice(0, 10),
        },
      })

      toast.success(
        status === 'approved'
          ? 'Invoice saved and approved.'
          : 'Invoice saved and rejected.',
      )
    } catch (error: any) {
      console.error(error)

      toast.error(
        error?.data?.message ||
        'Failed to update invoice.',
      )
    } finally {
      saving.value = false
    }
  })()
}

const onSubmit = handleSubmit(async values => {
  if (!isEditable.value || saving.value) {
    return
  }

  saving.value = true

  try {
    const updatedInvoice = await updateInvoice(
      props.invoice.id,
      {
        net_amount: values.net_amount,
        vat_amount: values.vat_amount,
        due_date: values.due_date,
      },
    )
    emit('updated', updatedInvoice)

    resetForm({
      values: {
        net_amount: Number(updatedInvoice.net_amount),
        vat_amount: Number(updatedInvoice.vat_amount),
        due_date: updatedInvoice.due_date.slice(0, 10),
      },
    })

    toast.success('Invoice updated successfully.')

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
    class="rounded-xl border border-gray-200 bg-white shadow-sm"
  >
    <div class="border-b border-gray-200 px-6 py-5">
      <h2 class="font-semibold">
        Edit invoice
      </h2>

      <p class="mt-1 text-sm text-gray-500">
        Update financial information and due date.
      </p>
    </div>

    <div
      v-if="!isEditable"
      class="p-6"
    >
      <div
        class="rounded-lg border border-gray-200 bg-gray-50 p-4"
      >
        <p class="text-sm font-medium text-gray-700">
          This invoice cannot be edited.
        </p>

        <p class="mt-1 text-sm text-gray-500">
          Only invoices with pending status can be updated.
        </p>
      </div>
    </div>

    <form
      v-else
      class="space-y-6 p-6"
      @submit="onSubmit"
    >
      <div
        v-if="serverError"
        class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700"
      >
        {{ serverError }}
      </div>

      <div class="grid gap-6 sm:grid-cols-2">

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
            {{ invoice.currency }}
          </div>

          <p class="mt-1 text-xs text-gray-400">
            Automatically calculated from net + VAT.
          </p>
        </div>

      </div>

      <div
        class="grid grid-cols-1 md:grid-cols-2 gap-3 border-t border-gray-100 pt-5"
      >
        <button
          type="submit"
          :disabled="saving"
          class="md:col-span-2 rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-gray-800 cursor-pointer disabled:cursor-not-allowed disabled:opacity-50"
        >
          {{ saving ? 'Saving...' : 'Save' }}
        </button>

        <button
          type="button"
          :disabled="saving"
          class="rounded-lg border border-emerald-600 text-emerald-600 px-4 py-2.5 text-sm font-medium transition hover:bg-emerald-700 hover:text-white cursor-pointer disabled:cursor-not-allowed disabled:opacity-50"
          @click="saveAndMakeStatus('approved')"
        >
          Save and approve
        </button>

        <button
          type="button"
          :disabled="saving"
          class="rounded-lg border border-red-600 text-red-600 px-4 py-2.5 text-sm font-medium transition hover:bg-red-700 hover:text-white cursor-pointer disabled:cursor-not-allowed disabled:opacity-50"
          @click="saveAndMakeStatus('rejected')"
        >
          Save and reject
        </button>
      </div>
    </form>
  </section>
</template>
