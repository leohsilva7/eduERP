<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PartnerRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:4', 'max:256'],
            'email' => ['required', 'email:rfc,dns', Rule::unique('partners', 'email')->ignore($this->partner)],
            'document' => ['required', 'string', 'max:20', 'min:11', Rule::unique('partners', 'document')->ignore($this->partner)],
            'phone_number' => ['required', 'string', 'max:17', Rule::unique('partners', 'phone_number')->ignore($this->partner)],
            'cep' => ['required', 'string', 'min:8', 'max:8'],
            'number' => ['required', 'string', 'min:1'],
            'complement' => ['nullable', 'string', 'max:100'],
            'street' => ['required', 'string', 'max:200'],
            'neighborhood' => ['required', 'string', 'max:200'],
            'state' => ['required', 'string', 'max:100'],
            'is_supplier' => ['required', 'boolean:'],
        ];
    }
}
