<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\CalculateNetSalaryAction;
use App\Enums\PaymentStatus;
use App\Http\Requests\PayslipRequest;
use App\Models\Employee;
use App\Models\Payment;
use App\Models\Payslip;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

final class PayslipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'page_size' => ['integer', 'min:1', 'max:50'],
            'page_number' => ['integer', 'min:1'],
        ]);
        $payslips = Payslip::query()
            ->with([
                'employee:id,name,salary',
                'payment:id,description,payment_date,expires_date,price,status,payslip_id',
            ])
            ->select(
                'payslips.id',
                'payslips.base_salary',
                'payslips.date_reference',
                'payslips.hours_extra',
                'payslips.INSS',
                'payslips.IRRF',
                'payslips.benefits',
                'payslips.others',
                'payslips.employee_id',
                'payslips.net_salary')
            ->paginate(perPage: $validated['page_size'] ?? 10, page: $validated['page_number'] ?? 1);

        return response()->json($payslips);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @throws Throwable
     */
    public function store(PayslipRequest $request, CalculateNetSalaryAction $calculateNetSalaryAction): JsonResponse
    {
        $validated = $request->validated();
        if (Payslip::query()
            ->where('payslips.employee_id', $validated['employee_id'])
            ->where('payslips.date_reference', $validated['date_reference'])
            ->exists()) {
            throw ValidationException::withMessages([
                'reference_month' => "A folha de Pagamento de {$validated['date_reference']} Já existe para esse Funcionário",
            ]);
        }
        $newPayslip = DB::transaction(function () use ($validated, $calculateNetSalaryAction) {
            $employee = Employee::query()
                ->findOrFail($validated['employee_id']);
            $netSalary = $calculateNetSalaryAction->execute(
                $employee->salary,
                $validated['hours_extra'],
                $validated['INSS'],
                $validated['IRRF'],
                $validated['benefits'],
                $validated['others'],
            );
            $validated['base_salary'] = $employee->salary;
            $validated['net_salary'] = $netSalary;
            $payslipArray = collect($validated)->except(['payment_date', 'expires_date'])->toArray();
            $payslip = Payslip::query()
                ->create($payslipArray);
            Payment::query()
                ->create([
                    'payslip_id' => $payslip->getKey(),
                    'payment_date' => $validated['payment_date'],
                    'expires_date' => $validated['expires_date'],
                    'price' => $netSalary,
                    'description' => "Conta Referente ao Pagamento do Salário do Funcionário {$employee->name} do Mês {$validated['date_reference']}",
                    'status' => PaymentStatus::PENDING,
                ]);

            return $payslip;
        });

        return response()->json([
            'message' => 'Folha de Pagamento Adicionada com Sucesso!',
            'payslip' => $newPayslip,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Payslip $payslip): JsonResponse
    {
        $payslip->load([
            'employee:id,name,salary',
            'payment:id,description,payment_date,expires_date,price,status,payslip_id',
        ]);

        return response()->json($payslip);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(PayslipRequest $request, Payslip $payslip, CalculateNetSalaryAction $calculateNetSalaryAction): JsonResponse
    {
        $validated = $request->validated();
        $updatedPayslip = DB::transaction(function () use ($validated, $payslip, $calculateNetSalaryAction) {
            $employee = Employee::query()
                ->findOrFail($validated['employee_id']);
            $payment = $payslip->payment;

            $netSalary = $calculateNetSalaryAction->execute(
                $employee->salary,
                $validated['hours_extra'],
                $validated['INSS'],
                $validated['IRRF'],
                $validated['benefits'],
                $validated['others'],
            );
            $validated['base_salary'] = $employee->salary;
            $validated['net_salary'] = $netSalary;
            $payslip->updateOrFail($validated);

            $payment->updateOrFail([
                'payments.payslip_id' => $payslip->getKey(),
                'payments.payment_date' => $validated['payment_date'],
                'payments.expires_date' => $validated['expires_date'],
                'payments.price' => $netSalary,
                'payments.description' => "Conta Referente ao Pagamento do Salário do Funcionário {$employee->name} do Mês {$validated['date_reference']}",
                'payments.status' => PaymentStatus::PENDING,
            ]);

            return $payslip;
        });

        return response()->json([
            'message' => 'Folha de Pagamento Atualizada com Sucesso!',
            'payslip' => $updatedPayslip,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payslip $payslip): JsonResponse
    {
        $payslip->load(['payment']);
        DB::transaction(function () use ($payslip) {
            $payment = $payslip->payment;
            if ($payment && $payment->status === PaymentStatus::PAID) {
                throw ValidationException::withMessages([
                    'error' => 'Você Não Pode Apagar uma Folha de Pagamento que já foi Paga.',
                ]);
            }
            $payment?->delete();
            $payslip->delete();
        });

        return response()->json([
            'message' => 'Folha de Pagamento Deletada com Sucesso!',
        ]);
    }
}
