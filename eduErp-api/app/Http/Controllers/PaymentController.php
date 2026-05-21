<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Http\Requests\PaymentRequest;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

final class PaymentController extends Controller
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
        $payments = Payment::query()
            ->with([
                'payslip:id,net_salary',
                'payslip.employee:id,name',
            ])
            ->select(['payments.description', 'payments.payment_date', 'payments.expires_date', 'payments.price', 'payments.status'])
            ->paginate(perPage: $validate['page_size'] ?? 10, page: $validate['page_number'] ?? 1);

        return response()->json($payments);
    }

    public function summary(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer'],
            'month' => ['required', 'integer', 'between:1,12'],
        ]);
        $startDate = Carbon::create($validated['year'], $validated['month']);
        $endDate = $startDate->copy()->endOfMonth();

        $total = Payment::query()
            ->whereBetween('payments.payment_date', [$startDate, $endDate])
            ->sum('payments.price');

        return response()->json([
            'year' => (int) $validated['year'],
            'month' => (int) $validated['month'],
            'total' => $total,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PaymentRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $newPayment = Payment::query()
            ->create([
                'payments.payment_date' => $validated['payment_date'],
                'payments.expires_date' => $validated['expires_date'],
                'payments.price' => $validated['price'],
                'payments.description' => $validated['description'],
                'payments.status' => PaymentStatus::PENDING,
            ]);

        return response()->json([
            'message' => 'Conta a Pagar Adicionada com Sucesso!',
            'payment' => $newPayment,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment): JsonResponse
    {
        $payment->load([
            'payslip:id,net_salary',
            'payslip.employee:id,name',
        ]);

        return response()->json($payment);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(PaymentRequest $request, Payment $payment)
    {
        $validated = $request->validated();
        $payment->updateOrFail($validated);

        return response()->json([
            'message' => 'Pagamento Atualizado com Sucesso!',
            'payment' => $payment,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @throws Throwable
     */
    public function destroy(Payment $payment): JsonResponse
    {
        $payment->deleteOrFail();

        return response()->json([
            'message' => 'Pagamento Deletado com Sucesso!',
        ]);
    }
}
