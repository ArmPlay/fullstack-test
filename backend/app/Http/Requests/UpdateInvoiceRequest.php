<?php

namespace App\Http\Requests;

use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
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

            'due_date' => [
                'required',
                'date',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $invoice = Invoice::find($this->route('id'));

                if (
                    $invoice &&
                    $this->input('due_date') < $invoice->issue_date->format('Y-m-d')
                ) {
                    $validator->errors()->add(
                        'due_date',
                        'Due date must be greater than or equal to issue date.'
                    );
                }
            },
        ];
    }
}