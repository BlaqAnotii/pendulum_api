<?php
/**
 * PENDULUM360 - Newsletter Controller
 * Manages newsletter subscriptions
 */

namespace App\Controllers;

use App\Models\Newsletter;
use App\Services\ResponseService;
use App\Helpers\Validator;
use App\Helpers\Request;

require_once __DIR__ . '/../../app/Models/Newsletter.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Helpers/Validator.php';
require_once __DIR__ . '/../../app/Helpers/Request.php';

class NewsletterController
{
    private Newsletter $newsletterModel;

    public function __construct()
    {
        $this->newsletterModel = new Newsletter();
    }

    // POST /api/newsletter/subscribe - Subscribe to newsletter
    public function subscribe(): void
    {
        $data = Request::body();

        $validator = new Validator($data);
        $validator->required('email')->email('email');

        if (!$validator->validate()) {
            ResponseService::error('Validation failed', 422, $validator->errors());
        }

        $result = $this->newsletterModel->subscribe([
            'email' => $data['email'],
            'name' => $data['name'] ?? null,
            'preferences' => $data['preferences'] ?? null
        ]);

        ResponseService::success($result['message'], $result);
    }

    // POST /api/newsletter/unsubscribe - Unsubscribe
    public function unsubscribe(): void
    {
        $data = Request::body();

        $validator = new Validator($data);
        $validator->required('email')->email('email');

        if (!$validator->validate()) {
            ResponseService::error('Validation failed', 422, $validator->errors());
        }

        $success = $this->newsletterModel->unsubscribe($data['email']);

        if ($success) {
            ResponseService::success('Successfully unsubscribed');
        } else {
            ResponseService::error('Email not found', 404);
        }
    }

    // GET /api/newsletter/verify/{token} - Verify subscription
    public function verify(string $token): void
    {
        $success = $this->newsletterModel->verify($token);

        if ($success) {
            ResponseService::success('Email verified successfully');
        } else {
            ResponseService::error('Invalid or expired token', 400);
        }
    }

    // GET /api/newsletter/stats - Get subscriber stats (admin)
    public function stats(): void
    {
        \App\Middleware\PermissionMiddleware::check('manage_users');

        $stats = $this->newsletterModel->getStats();
        ResponseService::success('Newsletter stats', $stats);
    }

    // GET /api/newsletter/subscribers - List subscribers (admin)
    public function subscribers(): void
    {
        \App\Middleware\PermissionMiddleware::check('manage_users');

        $limit = (int) Request::query('limit', 50);
        $subscribers = $this->newsletterModel->getRecent($limit);

        ResponseService::success('Subscribers retrieved', $subscribers);
    }

    // GET /api/newsletter/export - Export subscribers (admin)
    public function export(): void
    {
        \App\Middleware\PermissionMiddleware::check('manage_users');

        $subscribers = $this->newsletterModel->getActiveSubscribers();
        
        $csv = "Email,Name,Subscribed At\n";
        foreach ($subscribers as $sub) {
            $csv .= "{$sub['email']},{$sub['name']},{$sub['subscribed_at']}\n";
        }

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="subscribers.csv"');
        echo $csv;
        exit;
    }
}