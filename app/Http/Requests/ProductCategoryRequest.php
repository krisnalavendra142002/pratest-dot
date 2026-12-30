<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductCategoryRequest extends FormRequest
{
    /**
     * Indicates if the validator should stop on the first rule failure.
     */
    protected $stopOnFirstFailure = true;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $category = $this->route('product_category');

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('product_category', 'name')
                    ->ignore($category?->id)
                    ->whereNull('deleted_at'),
            ],
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:0,1',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => __('label.name').' '.__('label.category'),
            'description' => __('label.description'),
            'status' => __('label.status'),
        ];
    }
}
