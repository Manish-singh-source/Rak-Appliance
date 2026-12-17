<?php
declare(strict_types=1);

class Validator
{
    private array $errors = [];
    private array $data   = [];

    public function __construct(array $input)
    {
        $this->data = $input;
    }

    public function required(string $field, string $label): static
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value === '') {
            $this->errors[$field] = "$label is required.";
        }
        return $this;
    }

    public function email(string $field, string $label): static
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "Please enter a valid $label.";
        }
        return $this;
    }

    public function maxLength(string $field, string $label, int $max): static
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if (mb_strlen($value) > $max) {
            $this->errors[$field] = "$label must not exceed $max characters.";
        }
        return $this;
    }

    public function minLength(string $field, string $label, int $min): static
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value !== '' && mb_strlen($value) < $min) {
            $this->errors[$field] = "$label must be at least $min characters.";
        }
        return $this;
    }

    public function phone(string $field, string $label): static
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value !== '' && !preg_match('/^[0-9+() \-]{7,20}$/', $value)) {
            $this->errors[$field] = "Please enter a valid $label.";
        }
        return $this;
    }

    public function positiveInt(string $field, string $label): static
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value !== '') {
            $int = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($int === false) {
                $this->errors[$field] = "$label must be a positive whole number.";
            }
        }
        return $this;
    }

    public function inList(string $field, string $label, array $allowed): static
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value !== '' && !in_array($value, $allowed, true)) {
            $this->errors[$field] = "Please select a valid $label.";
        }
        return $this;
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): string
    {
        return array_values($this->errors)[0] ?? '';
    }

    public function value(string $field, mixed $default = ''): mixed
    {
        $v = $this->data[$field] ?? $default;
        return is_string($v) ? trim($v) : $v;
    }

    public function intValue(string $field, int $default = 0): int
    {
        $v = filter_var($this->data[$field] ?? '', FILTER_VALIDATE_INT);
        return ($v !== false) ? (int) $v : $default;
    }
}
