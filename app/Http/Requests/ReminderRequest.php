<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ReminderRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $arr = explode('@', $this->route()->getActionName());
        $method = isset($arr[1]) ? $arr[1] : '';

        switch ($method) {
            case 'store':
                return [
                    'proposal_id' => 'nullable|integer|exists:proposals,id',
                    'client_name' => 'required_without:proposal_id|nullable|string|max:255',
                    'reminder_content' => 'required|string',
                    'due_date' => 'required|date_format:Y-m-d',
                ];
            case 'update':
                return [
                    'proposal_id' => 'nullable|integer|exists:proposals,id',
                    'client_name' => 'nullable|string|max:255',
                    'reminder_content' => 'sometimes|required|string',
                    'due_date' => 'sometimes|required|date_format:Y-m-d',
                    'status' => 'nullable|in:pending,completed',
                ];
        }
        return [];
    }
}
