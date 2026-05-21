<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class EmployeeController extends Controller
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
        $employees = Employee::query()
            ->select(['employees.id', 'employees.name', 'employees.salary', 'employees.role', 'employees.hiring_date', 'employees.phone_number'])
            ->orderByDesc('employees.id')
            ->paginate(perPage: $validated['page_size'] ?? 10, page: $validated['page_number'] ?? 1);

        return response()->json($employees);
    }

    public function options(Request $request): JsonResponse
    {
        $query = Employee::query()
            ->select('employees.id', 'employees.name');
        $queryInput = $request->query('q');
        if ($queryInput) {
            $query->where('employees.name', 'like', "%{$queryInput}%");
        }

        return response()->json($query->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployeeRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $newEmployee = Employee::query()
            ->create($validated);

        return response()->json([
            'message' => 'Funcionário Adicionado com Sucesso!',
            'employee' => $newEmployee,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee): JsonResponse
    {
        $employee->load(['payslips:id,date_reference,net_salary']);

        return response()->json($employee);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmployeeRequest $request, Employee $employee): JsonResponse
    {
        $validated = $request->validated();
        $employee->update($validated);

        return response()->json([
            'message' => 'Funcionário Atualizado com Sucesso!',
            'employee' => $employee,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee): JsonResponse
    {
        $employee->delete();

        return response()->json([
            'message' => 'Funcionário Deletado com Sucesso!',
        ]);
    }
}
