<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ArrayCannotContainNullRule implements Rule
{
    public $param;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($param)
    {
        $this->position = $param;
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
        $result = [];

        foreach ($this->position as $key => $position) {
            $result[] = $value[$position];
        }

        return in_array(null, $result) ? false : true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Semua :attribute wajib untuk dipilih.';
    }
}
