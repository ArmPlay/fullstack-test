<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('invoices', 'number'),
            ],

            'supplier_name' => [
                'required',
                'string',
                'max:255',
            ],

            'supplier_tax_id' => [
                'required',
                'string',
                'max:255',
            ],

            'net_amount' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'vat_amount' => [
                'required',
                'numeric',
                'gte:0',
            ],

            'gross_amount' => [
                'required',
                'numeric',
                'gte:0',
            ],

            'currency' => [
                'required',
                'string',
                'size:3',
            ],

            'status' => [
                'required',
                'string',
                Rule::in([
                    'pending',
                    'approved',
                    'rejected',
                ]),
            ],

            'issue_date' => [
                'required',
                'date',
            ],

            'due_date' => [
                'required',
                'date',
                'after_or_equal:issue_date',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $netAmount = $this->input('net_amount');
                $vatAmount = $this->input('vat_amount');
                $grossAmount = $this->input('gross_amount');

                if (
                    is_numeric($netAmount) &&
                    is_numeric($vatAmount) &&
                    is_numeric($grossAmount) &&
                    bccomp(
                        (string) $grossAmount,
                        bcadd((string) $netAmount, (string) $vatAmount, 2),
                        2
                    ) !== 0
                ) {
                    $validator->errors()->add(
                        'gross_amount',
                        'Gross amount must equal net amount plus VAT amount.'
                    );
                }
            },
        ];
    }
}