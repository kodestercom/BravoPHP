<?php

declare(strict_types=1);

namespace App\Validators;

use BravoPHP\Validation\Validator;

final class RegisterValidator
{
    public static function validate(array $input): Validator
    {
        return new Validator($input, [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:254',
            'password' => 'required|string|min:10|confirmed',
        ]);
    }
}
