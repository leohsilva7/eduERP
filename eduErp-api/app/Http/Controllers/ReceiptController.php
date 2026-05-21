<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ReceiptRequest;
use App\Models\Receipt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

final class ReceiptController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $validate = $request->validate([
            'page_size' => ['integer', 'min:1', 'max:50'],
            'page_number' => ['integer', 'min:1'],
        ]);
        $receipts = Receipt::query()
            ->select(['receipts.description', 'receipts.date', 'receipts.price'])
            ->paginate(perPage: $validate['page_size'] ?? 10, page: $validate['page_number'] ?? 1);

        return response()->json($receipts);
    }

    public function summary(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer'],
            'month' => ['required', 'integer', 'between:1,12'],
        ]);
        $total = Receipt::query()
            ->whereYear('receipts.date', $validated['year'])
            ->whereMonth('receipts.date', $validated['month'])
            ->sum('receipts.price');

        return response()->json([
            'year' => (int) $validated['year'],
            'month' => (int) $validated['month'],
            'total' => $total,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReceiptRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $newReceipt = Receipt::query()
            ->create($validated);

        return response()->json([
            'message' => 'Conta a Receber Adicionada com Sucesso!',
            'receipt' => $newReceipt,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Receipt $receipt): JsonResponse
    {
        return response()->json($receipt);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(ReceiptRequest $request, Receipt $receipt): JsonResponse
    {
        $validated = $request->validated();
        $receipt->updateOrFail($validated);

        return response()->json([
            'message' => 'Conta a Receber Atualizada com Sucesso!',
            'receipt' => $receipt,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @throws Throwable
     */
    public function destroy(Receipt $receipt): JsonResponse
    {
        $receipt->deleteOrFail();

        return response()->json([
            'message' => 'Conta a Receber Deletada com Sucesso!',
        ]);
    }
}
