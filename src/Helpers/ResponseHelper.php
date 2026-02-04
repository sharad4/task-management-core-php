<?php
namespace App\Helpers;

/**
 * Response Helper - API Response Formatting
 * 
 * WHY: Standardizes API responses across the application
 * WHEN: Used in API endpoints and AJAX responses
 * HOW: Static methods for JSON, XML, and error responses
 */
class ResponseHelper
{
    public static function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    public static function success(string $message, array $data = [], int $status = 200): void
    {
        self::json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $status);
    }
    
    public static function error(string $message, array $errors = [], int $status = 400): void
    {
        self::json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $status);
    }
}
