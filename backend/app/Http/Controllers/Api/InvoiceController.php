<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Http\Requests\UpdateInvoiceStatusRequest;
use App\Models\Invoice;
use App\Services\InvoiceService;
use App\Exceptions\InvoiceNotEditableException;
use App\Enums\InvoiceStatus;
use Illuminate\Http\JsonResponse;

class InvoiceController extends Controller
{
    public function __construct(
        private readonly InvoiceService $invoiceService
    ) {
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => $this->invoiceService->getAll(),
        ]);
    }

    public function show(string $id): JsonResponse
    {
        return response()->json([
            'data' => $this->invoiceService->getById($id),
        ]);
    }

    public function store(StoreInvoiceRequest $request): JsonResponse
    {
        $invoice = $this->invoiceService->create(
            $request->validated()
        );

        return response()->json([
            'data' => $invoice,
        ], 201);
    }

    public function update(
        UpdateInvoiceRequest $request,
        string $id
    ): JsonResponse {
        $invoice = $this->invoiceService->getById($id);

        try {
            $invoice = $this->invoiceService->update(
                $invoice,
                $request->validated()
            );
        } catch (InvoiceNotEditableException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 409);
        }

        return response()->json([
            'data' => $invoice,
        ]);
    }

    public function updateStatus(
        UpdateInvoiceStatusRequest $request,
        string $id
    ): JsonResponse {
        $invoice = $this->invoiceService->getById($id);

        try {
            $invoice = $this->invoiceService->updateStatus(
                $invoice,
                InvoiceStatus::from($request->validated('status'))
            );
        } catch (InvoiceNotEditableException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 409);
        }

        return response()->json([
            'data' => $invoice,
        ]);
    }    
}
