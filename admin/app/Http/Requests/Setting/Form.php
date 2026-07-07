<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class Form extends FormRequest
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
            'status' => 'sometimes|required|in:0,1',
            'visibility' => 'sometimes|required|in:0,1',
            'custom_name' => 'sometimes|required|string',
            'admin_required' => 'sometimes|required|in:0,1',
            'registrant_required' => 'sometimes|required|in:0,1'
        ];
    }
}
