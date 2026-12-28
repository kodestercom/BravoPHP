<?php

declare(strict_types=1);

namespace App\Validators;

use BravoPHP\Validation\Validator;

final class LoginValidator
{
    public static function validate(array $input): Validator
    {
        return new Validator($input, ['email' => 'required|email', 'password' => 'required|string']);
    }
}
