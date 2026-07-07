<?php

namespace App\Http\Requests\Ewallet;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmationRequest extends FormRequest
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
            'payment_date'       => ['required'],
            'payment_note'       => ['nullable', 'string'],
            'payment_attachment' => ['required', 'image', 'max:2048'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'payment_date'       => 'tanggal transfer',
            'payment_note'       => 'keterangan',
            'payment_attachment' => 'bukti transfer',
        ];
    }
}
