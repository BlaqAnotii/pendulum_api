<?php
/**
 * PENDULUM360 - Notification Controller
 * Manages user notifications
 */

namespace App\Controllers;

use App\Models\Notification;
use App\Services\ResponseService;
use App\Helpers\Request;

require_once __DIR__ . '/../../app/Models/Notification.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Helpers/Request.php';

class NotificationController
{
    private Notification $notificationModel;

    public function __construct()
    {
        $this->notificationModel = new Notification();
    }

    // GET /api/notifications - Get user notifications
    public function index(): void
    {
        $authUser = \App\Middleware\AuthMiddleware::handle();
        $unreadOnly = Request::query('unread') === '1';

        $notifications = $this->notificationModel->getByUser($authUser->id, $unreadOnly);
        ResponseService::success('Notifications retrieved', $notifications);
    }

    // GET /api/notifications/unread-count - Get unread count
    public function unreadCount(): void
    {
        $authUser = \App\Middleware\AuthMiddleware::handle();
        $count = $this->notificationModel->getUnreadCount($authUser->id);
        ResponseService::success('Unread count', ['count' => $count]);
    }

    // PUT /api/notifications/{id}/read - Mark as read
    public function markRead(int $id): void
    {
        $authUser = \App\Middleware\AuthMiddleware::handle();
        $notification = $this->notificationModel->find($id);

        if (!$notification || $notification['user_id'] != $authUser->id) {
            ResponseService::error('Notification not found', 404);
        }

        $this->notificationModel->markAsRead($id);
        ResponseService::success('Notification marked as read');
    }

    // PUT /api/notifications/read-all - Mark all as read
    public function markAllRead(): void
    {
        $authUser = \App\Middleware\AuthMiddleware::handle();
        $this->notificationModel->markAllAsRead($authUser->id);
        ResponseService::success('All notifications marked as read');
    }

    // DELETE /api/notifications/{id} - Delete notification
    public function destroy(int $id): void
    {
        $authUser = \App\Middleware\AuthMiddleware::handle();
        $notification = $this->notificationModel->find($id);

        if (!$notification || $notification['user_id'] != $authUser->id) {
            ResponseService::error('Notification not found', 404);
        }

        $this->notificationModel->delete($id);
        ResponseService::success('Notification deleted');
    }
}