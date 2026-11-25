<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'desc' => 'required|array',
            'amount' => 'required|array',
            'desc.*' => 'required',
            'amount.*' => 'required|integer|min:100',
        ];
    }

    /**
     * Preparing the data before validating.
     */
    protected function prepareForValidation(): StoreTransactionRequest
    {
        $amountData = [];

        foreach ($this->amount as $amount) {
            $amountData[] = str_replace('.', '', $amount);
        }

        return $this->merge([
            'amount' => $amountData,
        ]);
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'desc' => 'deskripsi',
            'amount' => 'nominal',
            'desc.*' => 'deskripsi',
            'amount.*' => 'nominal',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'desc.required' => 'Kolom deskripsi wajib untuk diisi.',
            'amount.required' => 'Kolom nominal wajib untuk diisi.',
            'desc.*.required' => 'Kolom deskripsi wajib untuk diisi.',
            'amount.*.required' => 'Kolom nominal wajib untuk diisi.',
            'amount.*.min' => 'Kolom nominal minimal terisi Rp 100.',
        ];
    }
}
