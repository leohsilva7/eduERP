<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:256'],
            'salary' => ['required', 'decimal:0,2'],
            'birth_date' => ['required', 'date'],
            'hiring_date' => ['required', 'date'],
            'role' => ['required', 'string', 'max:50'],
            'phone_number' => ['required', 'string', 'max:18', Rule::unique('employees', 'phone_number')->ignore($this->employee)],
            'cep' => ['required', 'min:8', 'max:8'],
            'number' => ['required', 'string', 'max:10'],
            'complement' => ['nullable', 'string', 'max:50'],
            'street' => ['required', 'string', 'max:200'],
            'neighborhood' => ['required', 'string', 'max:256'],
            'state' => ['required', 'string', 'max:100'],
        ];
    }
}
