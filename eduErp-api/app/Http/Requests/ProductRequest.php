<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ProductCategory;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class ProductRequest extends FormRequest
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
            'partner_id' => ['required', 'integer', 'exists:partners,id'],
            'name' => ['required', 'string', 'max:256'],
            'code' => ['required', 'string', 'max:14', Rule::unique('products', 'code')->ignore($this->product)],
            'description' => ['string', 'max:500'],
            'stock_min' => ['required', 'integer', 'min:1'],
            'stock_max' => ['required', 'integer'],
            'stock_current' => ['required', 'integer'],
            'price' => ['required', 'decimal:0,2'],
            'category' => ['required', new Enum(ProductCategory::class)],
            'brand' => ['required', 'string', 'max:256'],
        ];
    }
}
