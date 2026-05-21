<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Receipt;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class BalanceController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer'],
            'month' => ['required', 'integer', 'between:1,12'],
        ]);
        $startDate = Carbon::create($validated['year'], $validated['month']);
        $endDate = $startDate->copy()->endOfMonth();

        $totalReceipts = Receipt::query()
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('receipts.price');
        $totalPayments = Payment::query()
            ->whereBetween('payments.payment_date', [$startDate, $endDate])
            ->sum('payments.price');
        $totalBalance = bcsub((string) $totalReceipts, (string) $totalPayments, 2);

        return response()->json([
            'year' => (int) $validated['year'],
            'month' => (int) $validated['month'],
            'data_range' => [
                'start' => $startDate->toIso8601String(),
                'end' => $endDate->toIso8601String(),
            ],
            'total_receipts' => $totalReceipts,
            'total_payments' => $totalPayments,
            'total_balance' => $totalBalance,
        ]);
    }
}
