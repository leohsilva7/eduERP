<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PayslipRequest extends FormRequest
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
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'date_reference' => ['required', 'date'],
            'hours_extra' => ['nullable', 'integer'],
            'INSS' => ['required', 'decimal:0,2'],
            'IRRF' => ['required', 'decimal:0,2'],
            'benefits' => ['required', 'decimal:0,2'],
            'others' => ['required', 'decimal:0,2'],
            'payment_date' => ['required', 'date'],
            'expires_date' => ['required', 'date'],
        ];
    }
}
