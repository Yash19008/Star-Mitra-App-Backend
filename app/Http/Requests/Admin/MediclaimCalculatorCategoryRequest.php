<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MediclaimCalculatorCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->input('name')) ? trim($this->input('name')) : $this->input('name'),
            'url' => is_string($this->input('url')) ? trim($this->input('url')) : $this->input('url'),
            'sort_order' => $this->input('sort_order') !== '' && $this->input('sort_order') !== null
                ? (int) $this->input('sort_order')
                : 1,
        ]);
    }

    public function rules(): array
    {
        $categoryId = $this->route('id');

        return [
            'name' => [
                'required',
                'string',
                'max:191',
                Rule::unique('mediclaim_calculator_categories', 'name')->ignore($categoryId),
            ],
            'url' => ['required', 'string', 'max:500', 'url:http,https'],
            'is_active' => ['required', 'in:0,1'],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:999999'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'A mediclaim calculator category with this name already exists.',
            'url.url' => 'Please enter a valid HTTP or HTTPS URL.',
        ];
    }
}
