<?php
/**
 * PENDULUM360 - Permission Middleware
 * Granular permission checks
 */

namespace App\Middleware;

use App\Services\ResponseService;

require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/AuthMiddleware.php';

class PermissionMiddleware
{
    private static array $permissions = [
        'super_admin' => ['create_article', 'edit_any_article', 'delete_article', 'publish_article', 'manage_users', 'manage_categories', 'import_news', 'manage_ads'],
        'editor' => ['create_article', 'edit_any_article', 'delete_article', 'publish_article', 'manage_categories', 'import_news'],
        'journalist' => ['create_article', 'edit_own_article']
    ];

    public static function check(string $permission): object
    {
        $user = AuthMiddleware::handle();
        $role = $user->role;

        if (!isset(self::$permissions[$role]) || !in_array($permission, self::$permissions[$role])) {
            ResponseService::error("Permission denied: $permission required", 403);
        }

        return $user;
    }
}