<?php

namespace App\Http\Requests\RoastBatch;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoastBatchRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'bean_id' => ['required', 'exists:beans,id'],
            'batch_code' => ['sometimes', 'string', 'max:255', 'unique:roast_batches,batch_code'],
            'roast_date' => ['sometimes', 'date'],
            'weight_in' => ['required', 'numeric', 'min:0.01'],
            'weight_out' => ['nullable', 'numeric', 'min:0', 'lt:weight_in'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'temperature_log' => ['nullable', 'array'],
            'first_crack_time' => ['nullable', 'integer', 'min:0'],
            'second_crack_time' => ['nullable', 'integer', 'min:0'],
            'status' => ['sometimes', 'string', 'in:pending,roasting,done'],
            'notes' => ['nullable', 'string'],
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
            'bean_id' => 'bean',
            'batch_code' => 'batch code',
            'roast_date' => 'roast date',
            'weight_in' => 'input weight',
            'weight_out' => 'output weight',
            'duration' => 'roasting duration',
            'temperature_log' => 'temperature log',
            'first_crack_time' => 'first crack time',
            'second_crack_time' => 'second crack time',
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
            'bean_id.required' => 'Please select a bean for this roast.',
            'bean_id.exists' => 'The selected bean does not exist.',
            'weight_in.required' => 'Please specify the input weight.',
            'weight_in.min' => 'Input weight must be at least 0.01 kg.',
            'weight_out.lt' => 'Output weight must be less than input weight.',
            'batch_code.unique' => 'This batch code is already in use.',
        ];
    }
}
