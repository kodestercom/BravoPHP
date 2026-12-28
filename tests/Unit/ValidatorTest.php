<?php

declare(strict_types=1);

use BravoPHP\Validation\ValidationException;
use BravoPHP\Validation\Validator;

bravo_test('validator accepts valid input and returns only declared fields', static function (): void {
    $validator = new Validator(
        ['name' => 'Bravo', 'email' => 'dev@example.test', 'extra' => 'discard'],
        ['name' => 'required|string|min:2', 'email' => 'required|email'],
    );
    bravo_assert($validator->passes());
    bravo_assert(!array_key_exists('extra', $validator->validated()));
});

bravo_test('validator reports required, email, confirmation and unknown rules', static function (): void {
    $validator = new Validator(['email' => 'invalid', 'password' => 'short'], [
        'name' => 'required|string',
        'email' => 'required|email',
        'password' => 'required|min:10|confirmed',
    ]);
    bravo_assert(count($validator->errors()) === 3);
    try {
        $validator->validated();
        bravo_assert(false);
    } catch (ValidationException $exception) {
        bravo_assert(isset($exception->errors()['email']));
    }
    try {
        (new Validator(['x' => 'a'], ['x' => 'made-up']))->errors();
        bravo_assert(false);
    } catch (InvalidArgumentException) {
        bravo_assert(true);
    }
});
