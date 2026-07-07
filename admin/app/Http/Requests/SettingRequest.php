<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;

class SettingRequest extends FormRequest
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
            'from_name' => 'required|string',
            'smtp_host' => 'required|string',
            'type_of_encryption' => 'required|string|in:ssl,tls',
            'smtp_username' => 'required|string',
            'smtp_password' => 'required|string',
        ];
    }

    /**
     * Menambahkan data smtp port bedasarkan
     * tipe enkripsi smtp yang telah dipilih.
     *
     * @return array
     */
    public function getCustomValidatedData()
    {
        if ($this->type_of_encryption === "ssl") {
            return Arr::add($this->validated(), 'smtp_port', '465');
        } elseif ($this->type_of_encryption === "tls") {
            return Arr::add($this->validated(), 'smtp_port', '587');
        } else {
            return $this->validated();
        }
    }
}
