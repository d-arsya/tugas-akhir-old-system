<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Str;

class UpdateTransactionItemRequest extends FormRequest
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
            'description' => 'required|string',
            'amount' => 'required|numeric',
        ];
    }

    /**
     * Preparing the data for validation.
     */
    protected function prepareForValidation(): UpdateTransactionItemRequest
    {
        return $this->merge([
            'amount' => Str::replace('.', '', $this->amount),
        ]);
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'description' => 'deskripsi',
            'amount' => 'nominal',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'description.required' => 'Kolom deskripsi wajib untuk diisi.',
            'amount.required' => 'Kolom nominal wajib untuk diisi.',
            'description.string' => 'Kolom deskripsi harus berupa teks.',
            'amount.numeric' => 'Kolom nominal harus berupa angka.',
        ];
    }
}
