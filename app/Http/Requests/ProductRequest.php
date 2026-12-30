<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    /**
     * Indicates if the validator should stop on the first rule failure.
     */
    protected $stopOnFirstFailure = true;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('price') && is_string($this->input('price'))) {
            $this->merge([
                'price' => str_replace('.', '', $this->input('price')),
            ]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'category_id' => [
                'required',
                Rule::exists('product_category', 'id')->whereNull('deleted_at'),
            ],
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('product', 'sku')
                    ->ignore($product?->id)
                    ->whereNull('deleted_at'),
            ],
            'name' => 'required|string|max:150',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:2000',
            'status' => 'required|in:0,1',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'category_id' => __('label.category'),
            'sku' => __('label.sku'),
            'name' => __('label.name').' '.__('label.product'),
            'price' => __('label.price'),
            'stock' => __('label.stock'),
            'description' => __('label.description'),
            'status' => __('label.status'),
        ];
    }
}
