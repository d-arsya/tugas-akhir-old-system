<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MajorRequest extends FormRequest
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
            'level' => 'required',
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
            'name' => 'nama',
            'level' => 'jenjang',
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
            'level.required' => 'Kolom jenjang wajib dipilih.'
        ];
    }
}
