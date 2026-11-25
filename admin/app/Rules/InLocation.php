<?php

namespace App\Rules;

use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use Illuminate\Contracts\Validation\Rule;

class InLocation implements Rule
{
    /**
     * [Province|Regency|District]
     *
     * @var mixed
     */
    protected $location;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($location)
    {
        $this->location = $location;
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
        if ($this->location == 'province') {
            return Province::where('id', $value)->exists();
        }

        if ($this->location == 'regency') {
            return Regency::where('id', $value)->exists();
        }

        if ($this->location == 'district') {
            return District::where('id', $value)->exists();
        }
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'ID ' . $this->location . ' tidak ada dalam database.';
    }
}
