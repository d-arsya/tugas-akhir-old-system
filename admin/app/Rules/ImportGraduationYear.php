<?php

namespace App\Rules;

use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ImportGraduationYear implements Rule
{
    /**
     * Tahun kelulusan
     *
     * @var int
     */
    protected $graduation_year;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($graduation_year)
    {
        //
        $this->graduation_year = $graduation_year;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return Date::excelToDateTimeObject($value)->format('Y') == $this->graduation_year;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Tahun kelulusan harus bernilai ' . $this->graduation_year . '.';
    }
}
