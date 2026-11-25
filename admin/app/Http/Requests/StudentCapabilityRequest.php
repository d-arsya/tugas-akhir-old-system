<?php

namespace App\Http\Requests;

use Dotenv\Validator;
use Illuminate\Contracts\Validation\Validator as ValidationValidator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StudentCapabilityRequest extends FormRequest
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
            'amount.*' => 'required|numeric|min:0',
            'note' => 'nullable|string'
        ];
    }

    /**
     * Custom attributes
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'note' => 'catatan',
        ];
    }

    /**
     * Custom messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'amount.*.required' => 'Biaya yang tersedia wajib untuk diisi.',
        ];
    }

     /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(ValidationValidator $validator)
    {
        $prev_value = "";
        $filtered = [];
        foreach ($validator->errors()->toArray() as $key => $error) {
            if ($prev_value != $error[0]) {
                $prev_value = $error[0];
                $filtered[$key] = $error;
            }
        }

        throw new HttpResponseException(response()->json([
            'errors' => $filtered
        ], 422));
    }
}
