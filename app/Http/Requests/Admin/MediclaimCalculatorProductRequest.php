<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MediclaimCalculatorProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $rawUrl = $this->input('url');
        $cleanUrl = is_string($rawUrl) ? trim($rawUrl) : $rawUrl;

        $this->merge([
            'name' => is_string($this->input('name')) ? trim($this->input('name')) : $this->input('name'),
            'product_id' => is_string($this->input('product_id')) ? trim($this->input('product_id')) : $this->input('product_id'),
            'url' => ($cleanUrl === '') ? null : $cleanUrl,
            'is_upcoming' => $this->input('is_upcoming', '0'),
            'sort_order' => $this->input('sort_order') !== '' && $this->input('sort_order') !== null
                ? (int) $this->input('sort_order')
                : 1,
        ]);
    }

    public function rules(): array
    {
        $productRecordId = $this->route('id');

        return [
            'category_id' => ['required', 'integer', 'exists:mediclaim_calculator_categories,id'],
            'name' => ['required', 'string', 'max:191'],
            'product_id' => [
                'required',
                'string',
                'max:100',
                Rule::unique('mediclaim_calculator_products', 'product_id')->ignore($productRecordId),
            ],
            'url' => ['nullable', 'string', 'max:500', 'url:http,https'],
            'is_upcoming' => ['nullable', 'in:0,1'],
            'is_active' => ['required', 'in:0,1'],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:999999'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category does not exist.',
            'product_id.unique' => 'A product with this Product ID already exists.',
            'url.url' => 'Please enter a valid HTTP or HTTPS URL.',
        ];
    }
}
