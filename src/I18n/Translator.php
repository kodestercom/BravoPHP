<?php

declare(strict_types=1);

namespace BravoPHP\I18n;

use RuntimeException;

final class Translator
{
    /** @var array<string, mixed> */
    private array $messages;

    public function __construct(string $directory, private readonly string $locale = 'en')
    {
        if (!preg_match('/^[a-z]{2}(?:[-_][A-Za-z0-9]{2,8})?$/', $locale)) {
            throw new RuntimeException('Locale must be a simple language tag.');
        }
        $file = rtrim($directory, DIRECTORY_SEPARATOR) . '/' . $locale . '/messages.php';
        if (!is_file($file)) {
            throw new RuntimeException("Translation file not found: {$file}");
        }
        $messages = require $file;
        if (!is_array($messages)) {
            throw new RuntimeException("Translation file must return an array: {$file}");
        }
        $this->messages = $messages;
    }

    /** @param array<string, scalar> $replace */
    public function get(string $key, array $replace = []): string
    {
        $message = $this->messages;
        foreach (explode('.', $key) as $segment) {
            $message = is_array($message) ? ($message[$segment] ?? null) : null;
        }
        if (!is_string($message)) {
            return $key;
        }
        foreach ($replace as $name => $value) {
            $message = str_replace(':' . $name, (string) $value, $message);
        }
        return $message;
    }
}
