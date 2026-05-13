<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class PasswordRequirements implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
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
        // Check if the password contains at least one non-alphanumeric character
        if (!preg_match('/[^A-Za-z0-9]/', $value)) {
            return false;
        }

        // Check if the password contains at least one uppercase character
        if (!preg_match('/[A-Z]/', $value)) {
            return false;
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The :attribute must have at least one non-alphanumeric character and one uppercase character.';
    }
}
