<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;

class StudentCostTermRequest extends FormRequest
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
            'type'              => 'sometimes|required|in:maximum,option',
            'amount'            => 'max:12|required_if:type,maximum',
            'amounts.*'         => 'bail|required_if:type,option',
            'period'            => 'sometimes|required|in:once,monthly,yearly',
            'once_bill'         => 'nullable|required_if:period,once|date_format:d/m/Y',
            'reminder_once'     => 'required_if:period,once',
            'month_bill'        => 'required_if:period,monthly',
            'month_of_month'    => 'required_if:period,monthly',
            'day_of_month'      => 'required_if:period,monthly',
            'reminder_monthly'  => 'required_if:period,monthly',
            'date_start_yearly' => 'required_if:period,yearly',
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
            'amount'             => 'biaya',
            'amounts'            => 'biaya',
            'type'               => 'tipe biaya',
            'period'             => 'periode',
            'date_start_once'    => 'tanggal mulai',
            'date_end_once'      => 'tanggal selesai',
            'once_bill'          => 'tanggal jatuh tempo',
            'reminder_once'      => 'pengingat',
            'date_start_monthly' => 'tanggal mulai',
            'date_end_monthly'   => 'tanggal selesai',
            'month_bill'         => 'ditagihkan',
            'month_of_month'     => 'bulan ke',
            'day_of_month'       => 'tanggal',
            'reminder_monthly'   => 'pengingat',
            'date_start_yearly'  => 'tanggal mulai',
            'date_end_yearly'    => 'tanggal selesai',
            'year_bill'          => 'ditagihkan',
            'year_of_year'       => 'tahun ke',
            'months_of_year'     => 'bulan ke',
            'day_of_year'        => 'tanggal',
            'reminder_yearly'    => 'pengingat',
        ];
    }

    /**
     * Custom messages
     *
     * @return array
     */
    public function messages()
    {
        $customMessages = [];

        foreach (Arr::wrap($this->get('amounts')) as $key => $value) {
            $keys = $key + 1;
            $customMessages['amounts.' . $key . '.required_if'] = "Kolom biaya ke $keys harus diisi";
        };

        return [
            'amount.required_if'             => 'Kolom :attribute wajib diisi',
            'date_start_once.required_if'    => 'Kolom :attribute wajib diisi',
            'date_end_once.required_if'      => 'Kolom :attribute wajib diisi',
            'once_bill.required_if'          => 'Kolom :attribute wajib diisi',
            'reminder_once.required_if'      => 'Kolom :attribute wajib diisi',
            'date_start_monthly.required_if' => 'Kolom :attribute wajib diisi',
            'date_end_monthly.required_if'   => 'Kolom :attribute wajib diisi',
            'month_bill.required_if'         => 'Kolom :attribute wajib diisi',
            'month_of_month.required_if'     => 'Kolom :attribute wajib diisi',
            'day_of_month.required_if'       => 'Kolom :attribute wajib diisi',
            'reminder_monthly.required_if'   => 'Kolom :attribute wajib diisi',
            'date_start_yearly.required_if'  => 'Kolom :attribute wajib diisi',
            'date_end_yearly.required_if'    => 'Kolom :attribute wajib diisi',
            'year_bill.required_if'          => 'Kolom :attribute wajib diisi',
            'year_of_year.required_if'       => 'Kolom :attribute wajib diisi',
            'month_of_year.required_if'      => 'Kolom :attribute wajib diisi',
            'day_of_year.required_if'        => 'Kolom :attribute wajib diisi',
            'reminder_yearly.required_if'    => 'Kolom :attribute wajib diisi',
        ] + $customMessages;
    }
}
