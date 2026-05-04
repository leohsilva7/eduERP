<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EntryRequest extends FormRequest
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
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'date_hour' => ['required', 'date'],
            'quantity' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'decimal:0,2'],
            'reason' => ['nullable', 'max:300'],
            'is_outflow' => ['nullable', 'boolean'],
        ];
    }
}
