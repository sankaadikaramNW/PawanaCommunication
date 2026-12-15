<?php
declare(strict_types=1);

namespace App\Core;

class Validator
{
    private array $errors = [];

    public function required(string $field, mixed $value, string $label): self
    {
        if (trim((string) $value) === '') {
            $this->errors[$field] = "{$label} is required.";
        }
        return $this;
    }

    public function maxLength(string $field, mixed $value, int $max, string $label): self
    {
        if (mb_strlen((string) $value) > $max) {
            $this->errors[$field] = "{$label} must not exceed {$max} characters.";
        }
        return $this;
    }

    public function minLength(string $field, mixed $value, int $min, string $label): self
    {
        if (trim((string) $value) !== '' && mb_strlen((string) $value) < $min) {
            $this->errors[$field] = "{$label} must be at least {$min} characters.";
        }
        return $this;
    }

    public function email(string $field, mixed $value, string $label = 'Email'): self
    {
        $val = trim((string) $value);
        if ($val !== '' && !filter_var($val, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "{$label} must be a valid email address.";
        }
        return $this;
    }

    public function numeric(string $field, mixed $value, string $label, float $min = 0.0): self
    {
        if ($value !== '' && $value !== null) {
            if (!is_numeric($value) || (float) $value < $min) {
                $this->errors[$field] = "{$label} must be a number of at least {$min}.";
            }
        }
        return $this;
    }

    public function urlOrPath(string $field, mixed $value, string $label): self
    {
        $val = trim((string) $value);
        if ($val === '') {
            return $this;
        }
        if (str_starts_with($val, '#') || str_starts_with($val, '/') || preg_match('/^[a-z0-9_.-]+\.php(\?.*)?$/i', $val)) {
            return $this;
        }
        if (!filter_var($val, FILTER_VALIDATE_URL)) {
            $this->errors[$field] = "{$label} must be a valid URL or relative path.";
        }
        return $this;
    }

    public function inList(string $field, mixed $value, array $allowed, string $label): self
    {
        if (!in_array((string) $value, $allowed, true)) {
            $this->errors[$field] = "Invalid value selected for {$label}.";
        }
        return $this;
    }

    public function addError(string $field, string $message): self
    {
        $this->errors[$field] = $message;
        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        return $this->errors === [] ? null : reset($this->errors);
    }
}
