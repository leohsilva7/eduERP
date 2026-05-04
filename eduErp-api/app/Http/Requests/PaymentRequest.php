<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\PaymentStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class PaymentRequest extends FormRequest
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
        $rules = [
            'payment_date' => ['required', 'date'],
            'expires_date' => ['required', 'date'],
            'price' => ['required', 'decimal:0,2'],
            'description' => ['required', 'string', 'max:500'],
        ];
        if ($this->routeIs('payments.update')) {
            $rules['status'] = ['required', new Enum(PaymentStatus::class)];
        }

        return $rules;
    }
}
