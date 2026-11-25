<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LevelRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'status' => 'required',
        ];
    }

    /**
     * Custom attributes
     *
     * @return void
     */
    public function attributes()
    {
        return [
            'name' => 'nama janjang',
            'status' => 'status psb',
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
            'status.required' => 'Kolom status psb wajib dipilih.'
        ];
    }

    
}
