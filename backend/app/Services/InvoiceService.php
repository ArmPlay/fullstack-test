<?php

namespace App\Services;

use App\Enums\InvoiceStatus;
use App\Exceptions\InvoiceNotEditableException;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Collection;

class InvoiceService
{
    public function getAll(): Collection
    {
        return Invoice::query()
            ->orderByDesc('created_at')
            ->get();
    }

    public function getById(string $id): Invoice
    {
        return Invoice::query()->findOrFail($id);
    }

    public function create(array $data): Invoice
    {
        return Invoice::create($data);
    }

    public function update(Invoice $invoice, array $data): Invoice
    {
        if ($invoice->status !== InvoiceStatus::Pending) {
            throw new InvoiceNotEditableException(
                'Only pending invoices can be updated.'
            );
        }

        $data['gross_amount'] = bcadd(
            (string) $data['net_amount'],
            (string) $data['vat_amount'],
            2
        );

        $invoice->update($data);

        return $invoice->refresh();
    }

    public function updateStatus(
        Invoice $invoice,
        InvoiceStatus $status
    ): Invoice {
        if ($invoice->status !== InvoiceStatus::Pending) {
            throw new InvoiceNotEditableException(
                'Only pending invoices can change status.'
            );
        }

        if (
            !in_array(
                $status,
                [
                    InvoiceStatus::Approved,
                    InvoiceStatus::Rejected,
                ],
                true
            )
        ) {
            throw new InvoiceNotEditableException(
                'Invoice can only be approved or rejected.'
            );
        }

        $invoice->update([
            'status' => $status,
        ]);

        return $invoice->refresh();
    }
}