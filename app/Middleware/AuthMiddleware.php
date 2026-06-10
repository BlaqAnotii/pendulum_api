<?php
/**
 * PENDULUM360 - Auth Middleware
 * Validates JWT tokens on protected routes
 */

namespace App\Middleware;

use App\Services\JwtService;
use App\Services\ResponseService;

require_once __DIR__ . '/../../app/Services/JwtService.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';

class AuthMiddleware
{
    public static function handle(): object
    {
        $token = JwtService::extractToken();

        if (!$token) {
            ResponseService::error('Authorization token required', 401);
        }

        try {
            $user = JwtService::verify($token);
            return $user;
        } catch (\Exception $e) {
            ResponseService::error('Invalid or expired token: ' . $e->getMessage(), 401);
        }
    }
}