<?php

declare(strict_types=1);

use BravoPHP\I18n\Translator;

bravo_test('translator resolves Indonesian keys and replacements', static function (): void {
    $translator = new Translator(dirname(__DIR__, 2) . '/resources/lang', 'id');
    bravo_assert($translator->get('welcome', ['name' => 'BravoPHP']) === 'Selamat datang di BravoPHP.');
    bravo_assert($translator->get('missing.key') === 'missing.key');
});
