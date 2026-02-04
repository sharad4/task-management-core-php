<?php
namespace App\Security;

/**
 * Input Validation Class
 * 
 * WHY: Prevents invalid data from entering the system
 * WHEN: Before processing any user input
 * HOW: Multiple validation methods for different data types
 * 
 * INTERVIEW Q: Why validate input?
 * A: Security, data integrity, better error messages
 */
class Validator
{
    private array $errors = [];
    
    public function required(string $field, $value): bool
    {
        if (empty($value) && $value !== '0') {
            $this->errors[$field] = ucfirst($field) . ' is required';
            return false;
        }
        return true;
    }
    
    public function email(string $field, string $value): bool
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = 'Invalid email format';
            return false;
        }
        return true;
    }
    
    public function minLength(string $field, string $value, int $min): bool
    {
        if (strlen($value) < $min) {
            $this->errors[$field] = ucfirst($field) . " must be at least {$min} characters";
            return false;
        }
        return true;
    }
    
    public function maxLength(string $field, string $value, int $max): bool
    {
        if (strlen($value) > $max) {
            $this->errors[$field] = ucfirst($field) . " must not exceed {$max} characters";
            return false;
        }
        return true;
    }
    
    public function pattern(string $field, string $value, string $pattern, string $message): bool
    {
        if (!preg_match($pattern, $value)) {
            $this->errors[$field] = $message;
            return false;
        }
        return true;
    }
    
    public function getErrors(): array
    {
        return $this->errors;
    }
    
    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }
}
