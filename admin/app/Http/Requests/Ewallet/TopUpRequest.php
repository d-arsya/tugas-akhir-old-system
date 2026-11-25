<?php

namespace App\Http\Requests\Ewallet;

use Illuminate\Foundation\Http\FormRequest;

class TopUpRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'amount'    => ['required', 'min:4'],
        ];
    }

    public function messages()
    {
        return [
            'amount.required'   => 'Kolom nominal wajib untuk diisi.',
            'amount.min'        => 'Minimal nominal transaksi adalah Rp1.000.',
        ];
    }
}
