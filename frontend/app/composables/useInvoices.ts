import type {
  Invoice,
  InvoiceResponse,
  InvoicesResponse,
} from '~/types/invoice'

export const useInvoices = () => {
  const config = useRuntimeConfig()

  const invoices = useState<Invoice[]>('invoices', () => [])

  const getInvoices = async (): Promise<Invoice[]> => {
    const response = await $fetch<InvoicesResponse>(
      `${config.public.apiBase}/invoices`,
    )

    invoices.value = response.data

    return response.data
  }

  const getInvoice = async (id: string): Promise<Invoice> => {
    const response = await $fetch<InvoiceResponse>(
      `${config.public.apiBase}/invoices/${id}`,
    )

    return response.data
  }

  const updateInvoice = async (
    id: string,
    data: {
      net_amount: number
      vat_amount: number
      due_date: string
    },
  ): Promise<Invoice> => {
    const response = await $fetch<InvoiceResponse>(
      `${config.public.apiBase}/invoices/${id}`,
      {
        method: 'PUT',
        body: data,
      },
    )

    const updatedInvoice = response.data

    const index = invoices.value.findIndex(
      invoice => invoice.id === id,
    )

    if (index !== -1) {
      invoices.value[index] = updatedInvoice
    }

    return updatedInvoice
  }

  const createInvoice = async (
    data: {
        number: string
        supplier_name: string
        supplier_tax_id: string
        net_amount: number
        vat_amount: number
        gross_amount: number
        currency: string
        status: 'pending'
        issue_date: string
        due_date: string
    },
    ): Promise<Invoice> => {
    const response = await $fetch<InvoiceResponse>(
        `${config.public.apiBase}/invoices`,
        {
        method: 'POST',
        body: data,
        },
    )

    const createdInvoice = response.data

    invoices.value = [
        createdInvoice,
        ...invoices.value,
    ]

    return createdInvoice
  }

  const updateInvoiceStatus = async (
    id: string,
    status: 'approved' | 'rejected',
  ): Promise<Invoice> => {
    const response = await $fetch<InvoiceResponse>(
      `${config.public.apiBase}/invoices/${id}/status`,
      {
        method: 'PATCH',
        body: {
          status,
        },
      },
    )

    const updatedInvoice = response.data

    const index = invoices.value.findIndex(
      invoice => invoice.id === id,
    )

    if (index !== -1) {
      invoices.value[index] = updatedInvoice
    }

    return updatedInvoice
  }

  return {
    invoices,
    getInvoices,
    getInvoice,
    updateInvoice,
    updateInvoiceStatus,
    createInvoice
  }
}