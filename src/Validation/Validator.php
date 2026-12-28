<?php

declare(strict_types=1);

namespace BravoPHP\Validation;

final class Validator
{
    /** @param array<string, mixed> $data
     *  @param array<string, string|list<string>> $rules
     */
    public function __construct(private readonly array $data, private readonly array $rules)
    {
    }

    /** @return array<string, list<string>> */
    public function errors(): array
    {
        $errors = [];
        foreach ($this->rules as $field => $ruleSet) {
            $rules = is_array($ruleSet) ? $ruleSet : explode('|', $ruleSet);
            $value = $this->data[$field] ?? null;
            foreach ($rules as $rule) {
                [$ruleName, $argument] = array_pad(explode(':', $rule, 2), 2, null);
                if (!in_array($ruleName, [
                    'required', 'nullable', 'string', 'email', 'integer', 'numeric',
                    'min', 'max', 'confirmed', 'in',
                ], true)) {
                    throw new \InvalidArgumentException("Unknown validation rule: {$ruleName}");
                }
                if (in_array($ruleName, ['min', 'max', 'in'], true) && $argument === null) {
                    throw new \InvalidArgumentException("Validation rule {$ruleName} requires an argument.");
                }
            }
            if ($value === null && !in_array('required', $rules, true)) {
                continue;
            }
            foreach ($rules as $rule) {
                [$name, $argument] = array_pad(explode(':', $rule, 2), 2, null);
                $valid = match ($name) {
                    'required' => !($value === null || $value === ''),
                    'nullable' => true,
                    'string' => is_string($value),
                    'email' => is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
                    'integer' => filter_var($value, FILTER_VALIDATE_INT) !== false,
                    'numeric' => is_numeric($value),
                    'min' => $this->size($value, $rules) >= (float) $argument,
                    'max' => $this->size($value, $rules) <= (float) $argument,
                    'confirmed' => array_key_exists($field . '_confirmation', $this->data)
                        && $this->data[$field . '_confirmation'] === $value,
                    'in' => $argument !== null && in_array((string) $value, explode(',', $argument), true),
                    default => throw new \InvalidArgumentException("Unknown validation rule: {$name}"),
                };
                if (!$valid) {
                    $errors[$field][] = "The {$field} field failed the {$name} rule.";
                }
                if ($name === 'nullable' && ($value === null || $value === '')) {
                    break;
                }
                if ($name === 'required' && !$valid) {
                    break;
                }
            }
        }
        return $errors;
    }

    public function passes(): bool
    {
        return $this->errors() === [];
    }

    /** @return array<string, mixed> */
    public function validated(): array
    {
        $errors = $this->errors();
        if ($errors !== []) {
            throw new ValidationException($errors);
        }
        return array_intersect_key($this->data, $this->rules);
    }

    private function size(mixed $value, array $rules): float
    {
        if (is_numeric($value) && (in_array('numeric', $rules, true) || in_array('integer', $rules, true))) {
            return (float) $value;
        }
        return is_string($value) ? strlen($value) : 0;
    }
}
