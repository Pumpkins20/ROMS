<?php

namespace App\Http\Requests\Bean;

use Illuminate\Foundation\Http\FormRequest;

class StoreBeanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Later, we'll add role-based authorization
        // For now, allow all authenticated users
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'origin' => ['required', 'string', 'max:255'],
            'varietas' => ['nullable', 'string', 'max:255'],
            'process' => ['nullable', 'string', 'max:255'],
            'density' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'moisture' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'stock' => ['required', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'status' => ['sometimes', 'string', 'in:active,inactive'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'bean name',
            'origin' => 'origin country',
            'varietas' => 'coffee varietas',
            'process' => 'processing method',
            'density' => 'bean density',
            'moisture' => 'moisture content',
            'stock' => 'stock quantity',
            'supplier' => 'supplier name',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please provide a name for this bean.',
            'origin.required' => 'Please specify the origin country.',
            'stock.required' => 'Please specify the initial stock quantity.',
            'stock.min' => 'Stock cannot be negative.',
            'moisture.max' => 'Moisture content cannot exceed 100%.',
        ];
    }
}
