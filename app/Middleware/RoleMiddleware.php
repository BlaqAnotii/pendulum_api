<?php
/**
 * PENDULUM360 - Role Middleware
 * Checks user roles for route access
 */

namespace App\Middleware;

use App\Services\ResponseService;

require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/AuthMiddleware.php';

class RoleMiddleware
{
    public static function handle(array $allowedRoles): object
    {
        $user = AuthMiddleware::handle();

        if (!in_array($user->role, $allowedRoles)) {
            ResponseService::error('Access denied. Required role: ' . implode(' or ', $allowedRoles), 403);
        }

        return $user;
    }
}