<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccountancyRequest extends FormRequest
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
        $default_rules = [
            'name' => 'required|string|max:255',
            'is_parent' => 'sometimes|required|in:0,1',
            'parent_id' => 'required_if:is_parent,0',
            'is_student_cost' => 'nullable|boolean',
            'note' => 'nullable|string|max:500',
        ];

        // Hati-hati di sini
        if ($this->is_parent == 0) {
            return array_merge($default_rules, [
                'group' => 'nullable|string|in:expense,income',
            ]);
        }

        return $default_rules;
    }

    /**
     * Custom attributes
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'name' => 'nama',
            'is_parent' => 'terapkan sebagai',
            'parent_id' => 'pilih induk akun',
            'group' => 'pengelompokan',
            'is_student_cost' => 'Tetapkan sebagai biaya santri',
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
            'parent_id.required_if' => 'Kolom :attribute wajib dipilih.',
        ];
    }
}
