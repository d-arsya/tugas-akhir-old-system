<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;

class AutoNumericRule implements Rule
{
    protected int $min_value;

    protected string $message;

    protected string $translate_attribute;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(int $min_value, string $translate_attribute = null)
    {
        $this->min_value           = $min_value;
        $this->translate_attribute = $translate_attribute;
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
        if ($value) {
            $integerValue = intval(str_replace('.', '', $value));

            if ($integerValue >= $this->min_value) {
                return true;
            } else {
                $this->message = trans('validation.min.numeric', [
                    'Attribute' => $this->translate_attribute ?? $attribute,
                    'min'       => $this->min_value
                ]);
            }
        } else {
            $this->message = trans('validation.required', ['attribute' => $this->translate_attribute ?? $attribute]);
        }
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return $this->message;
    }
}
