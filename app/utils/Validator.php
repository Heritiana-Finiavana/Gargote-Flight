<?php

declare(strict_types=1);

namespace app\utils;

class Validator
{
    private array $errors = [];

    public function required(string $field, mixed $value, string $label): self
    {
        if ($value === null || trim((string) $value) === '') {
            $this->errors[$field] = "Le champ « {$label} » est requis.";
        }
        return $this;
    }

    public function lengthBetween(string $field, string $value, int $min, int $max, string $label): self
    {
        if (isset($this->errors[$field])) {
            return $this;
        }
        $len = mb_strlen(trim($value));
        if ($len < $min || $len > $max) {
            $this->errors[$field] = "Le champ « {$label} » doit contenir entre {$min} et {$max} caractères.";
        }
        return $this;
    }

    public function positiveNumber(string $field, mixed $value, string $label): self
    {
        if (isset($this->errors[$field])) {
            return $this;
        }
        if ($value === '' || !is_numeric($value) || (float) $value <= 0) {
            $this->errors[$field] = "Le champ « {$label} » doit être un nombre strictement positif.";
        }
        return $this;
    }

    public function email(string $field, string $value, string $label = 'Email'): self
    {
        if (isset($this->errors[$field])) {
            return $this;
        }
        if (!filter_var(trim($value), FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "Le champ « {$label} » doit contenir une adresse email valide.";
        }
        return $this;
    }

    public function inList(string $field, mixed $value, array $allowed, string $label): self
    {
        if (isset($this->errors[$field])) {
            return $this;
        }
        if (!in_array($value, $allowed, true)) {
            $this->errors[$field] = "La valeur sélectionnée pour « {$label} » est invalide.";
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
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
