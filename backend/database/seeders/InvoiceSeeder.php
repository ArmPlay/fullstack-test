<?php

namespace Database\Seeders;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        Invoice::create([
            'number' => 'INV-2026-001',
            'supplier_name' => 'ACME Ltd',
            'supplier_tax_id' => '1234567890',
            'net_amount' => 1000.00,
            'vat_amount' => 200.00,
            'gross_amount' => 1200.00,
            'currency' => 'UAH',
            'status' => InvoiceStatus::Pending,
            'issue_date' => '2026-08-10',
            'due_date' => '2026-08-30',
        ]);

        Invoice::create([
            'number' => 'INV-2026-002',
            'supplier_name' => 'Global Trade LLC',
            'supplier_tax_id' => '9876543210',
            'net_amount' => 4500.00,
            'vat_amount' => 900.00,
            'gross_amount' => 5400.00,
            'currency' => 'UAH',
            'status' => InvoiceStatus::Approved,
            'issue_date' => '2026-08-05',
            'due_date' => '2026-08-20',
        ]);

        Invoice::create([
            'number' => 'INV-2026-003',
            'supplier_name' => 'Example Corp',
            'supplier_tax_id' => '5555555555',
            'net_amount' => 750.00,
            'vat_amount' => 150.00,
            'gross_amount' => 900.00,
            'currency' => 'EUR',
            'status' => InvoiceStatus::Rejected,
            'issue_date' => '2026-08-01',
            'due_date' => '2026-08-15',
        ]);
    }
}