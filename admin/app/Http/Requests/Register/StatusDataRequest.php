<?php

namespace App\Http\Requests\Register;

use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;

class StatusDataRequest extends FormRequest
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
            'data_validation' => 'sometimes|required|in:valid,invalid',
            'data_validation_note' => 'sometimes|required_if:data_validation,invalid',
            'indent_test' => 'sometimes|required|in:success,failed',
            'regular_test' => 'sometimes|required|in:success,failed',
            'approval_status' => 'sometimes|required|in:approve,reject,reserve,wait'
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
            'data_validation' => 'validasi data',
            'data_validation_note' => 'catatan validasi data',
            'indent_test' => 'tes indent',
            'regular_test' => 'tes reguler',
            'approval_status' => 'status penerimaan'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        $attributes = [
            'data_validation.required',
            'data_validation_note.required',
            'indent_test.required',
            'regular_test.required',
            'approval_status.required',
        ];

        $choose_messages = [];

        foreach ($attributes as $key => $attribute) {
            $choose_messages[$attribute] = 'Kolom :attribute wajib untuk dipilih.';
        }

        $messages = array_merge($choose_messages, [
            'data_validation_note.required_if' => 'Kolom :attribute wajib untuk diisi.'
        ]);

        return $messages;
    }

    /**
     * Mengirim pemberitahuan data invalid ke email pendaftar
     *
     * @return void
     */
    public function sendEmailIfInvalid()
    {
        if ($this->route('registrant')->data_validation != 'invalid' && $this->data_validation === 'invalid') {
            $this->route('registrant')->sendInvalidDataNotification();
        }
    }
}
