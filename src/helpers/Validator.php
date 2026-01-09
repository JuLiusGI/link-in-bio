<?php
declare(strict_types=1);

/**
 * Input Validator
 * 
 * Utility class for validating and sanitizing user input.
 */

class Validator
{
    private array $errors = [];
    private array $data = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Validate required field
     */
    public function required(string $field, string $label = null): self
    {
        $label = $label ?? ucfirst($field);
        
        if (!isset($this->data[$field]) || trim((string)$this->data[$field]) === '') {
            $this->errors[$field] = "{$label} is required.";
        }
        
        return $this;
    }

    /**
     * Validate email format
     */
    public function email(string $field): self
    {
        if (isset($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "Please enter a valid email address.";
        }
        
        return $this;
    }

    /**
     * Validate URL format
     */
    public function url(string $field): self
    {
        if (isset($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_URL)) {
            $this->errors[$field] = "Please enter a valid URL.";
        }
        
        return $this;
    }

    /**
     * Validate minimum length
     */
    public function minLength(string $field, int $min, string $label = null): self
    {
        $label = $label ?? ucfirst($field);
        
        if (isset($this->data[$field]) && strlen((string)$this->data[$field]) < $min) {
            $this->errors[$field] = "{$label} must be at least {$min} characters.";
        }
        
        return $this;
    }

    /**
     * Validate maximum length
     */
    public function maxLength(string $field, int $max, string $label = null): self
    {
        $label = $label ?? ucfirst($field);
        
        if (isset($this->data[$field]) && strlen((string)$this->data[$field]) > $max) {
            $this->errors[$field] = "{$label} must not exceed {$max} characters.";
        }
        
        return $this;
    }

    /**
     * Validate alphanumeric with underscores (for username)
     */
    public function alphanumeric(string $field, string $label = null): self
    {
        $label = $label ?? ucfirst($field);
        
        if (isset($this->data[$field]) && !preg_match('/^[a-zA-Z0-9_]+$/', (string)$this->data[$field])) {
            $this->errors[$field] = "{$label} can only contain letters, numbers, and underscores.";
        }
        
        return $this;
    }

    /**
     * Check if validation passed
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * Check if validation failed
     */
    public function fails(): bool
    {
        return !$this->passes();
    }

    /**
     * Get all errors
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Get first error message
     */
    public function firstError(): ?string
    {
        return $this->errors ? reset($this->errors) : null;
    }

    /**
     * Get error for specific field
     */
    public function error(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }

    /**
     * Sanitize string for safe output
     */
    public static function sanitize(string $value): string
    {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitize array of strings
     */
    public static function sanitizeArray(array $data): array
    {
        return array_map(fn($v) => is_string($v) ? self::sanitize($v) : $v, $data);
    }
}
