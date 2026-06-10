<?php
/**
 * PENDULUM360 - Response Service
 * Standardized JSON API responses
 */

namespace App\Services;

require_once __DIR__ . '/../../config/Config.php';

class ResponseService
{
    public static function success(string $message = 'Success', mixed $data = null, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        
        $response = [
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ];
        
        echo json_encode($response);
        exit;
    }

    public static function error(string $message = 'Error', int $code = 400, mixed $errors = null): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        
        $response = [
            'status' => 'error',
            'message' => $message
        ];
        
        if ($errors !== null) {
            $response['errors'] = $errors;
        }
        
        echo json_encode($response);
        exit;
    }

    public static function paginated(array $items, int $total, int $page, int $perPage): void
    {
        $totalPages = (int) ceil($total / $perPage);
        
        self::success('Data retrieved', [
            'items' => $items,
            'pagination' => [
                'total' => $total,
                'per_page' => $perPage,
                'current_page' => $page,
                'total_pages' => $totalPages,
                'has_next' => $page < $totalPages,
                'has_prev' => $page > 1
            ]
        ]);
    }

    public static function setCorsHeaders(): void
    {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        
        if (in_array($origin, \Config::$ALLOWED_ORIGINS)) {
            header("Access-Control-Allow-Origin: $origin");
        } else {
            header("Access-Control-Allow-Origin: *");
        }
        
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Allow-Credentials: true');
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }
}