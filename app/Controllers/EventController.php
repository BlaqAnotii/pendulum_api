<?php
/**
 * PENDULUM360 - Event Controller
 * Manages events and conferences
 */

namespace App\Controllers;

use App\Models\Event;
use App\Services\ResponseService;
use App\Helpers\Validator;
use App\Helpers\Request;
use App\Helpers\Utils;
use App\Middleware\PermissionMiddleware;

require_once __DIR__ . '/../../app/Models/Event.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Helpers/Validator.php';
require_once __DIR__ . '/../../app/Helpers/Request.php';
require_once __DIR__ . '/../../app/Helpers/Utils.php';
require_once __DIR__ . '/../../app/Middleware/PermissionMiddleware.php';

class EventController
{
    private Event $eventModel;

    public function __construct()
    {
        $this->eventModel = new Event();
    }

    // GET /api/events - List upcoming events
    public function index(): void
    {
        $page = (int) Request::query('page', 1);
        $perPage = (int) Request::query('per_page', 10);
        $type = Request::query('type');

        if ($type) {
            $result = $this->eventModel->getByType($type, $page, $perPage);
            ResponseService::paginated(
                $result['items'],
                $result['total'],
                $result['page'],
                $result['per_page']
            );
        } else {
            $events = $this->eventModel->getUpcoming($perPage);
            ResponseService::success('Upcoming events', $events);
        }
    }

    // GET /api/events/featured - Get featured events
    public function featured(): void
    {
        $events = $this->eventModel->getFeatured();
        ResponseService::success('Featured events', $events);
    }

    // GET /api/events/{slug} - Get single event
    public function show(string $slug): void
    {
        $event = $this->eventModel->findBySlug($slug);

        if (!$event) {
            ResponseService::error('Event not found', 404);
        }

        $event['attendees'] = $this->eventModel->getAttendees($event['id']);
        ResponseService::success('Event retrieved', $event);
    }

    // POST /api/events - Create event
    public function store(): void
    {
        PermissionMiddleware::check('manage_users');
        $data = Request::body();

        $validator = new Validator($data);
        $validator->required('title')->min('title', 3)
                  ->required('start_date')
                  ->required('event_type');

        if (!$validator->validate()) {
            ResponseService::error('Validation failed', 422, $validator->errors());
        }

        $slug = Utils::generateUniqueSlug($data['title'], function($s) {
            return (bool) (new Event())->findBySlug($s);
        });

        $eventId = $this->eventModel->createEvent([
            'title' => $data['title'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'image_url' => $data['image_url'] ?? null,
            'event_type' => $data['event_type'],
            'venue' => $data['venue'] ?? null,
            'address' => $data['address'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?? null,
            'registration_url' => $data['registration_url'] ?? null,
            'ticket_price' => $data['ticket_price'] ?? 0.00,
            'capacity' => $data['capacity'] ?? null,
            'is_featured' => $data['is_featured'] ?? 0
        ]);

        ResponseService::success('Event created successfully', [
            'event_id' => $eventId,
            'slug' => $slug
        ], 201);
    }

    // PUT /api/events/{id} - Update event
    public function update(int $id): void
    {
        PermissionMiddleware::check('manage_users');

        $event = $this->eventModel->find($id);
        if (!$event) {
            ResponseService::error('Event not found', 404);
        }

        $data = Request::body();
        $updateData = [];

        $fields = ['title', 'slug', 'description', 'image_url', 'event_type', 'venue',
                   'address', 'start_date', 'end_date', 'registration_url', 'ticket_price',
                   'capacity', 'is_featured', 'status'];
        
        foreach ($fields as $field) {
            if (isset($data[$field])) $updateData[$field] = $data[$field];
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');
        $this->eventModel->update($id, $updateData);

        ResponseService::success('Event updated successfully');
    }

    // DELETE /api/events/{id} - Delete event
    public function destroy(int $id): void
    {
        PermissionMiddleware::check('manage_users');

        $event = $this->eventModel->find($id);
        if (!$event) {
            ResponseService::error('Event not found', 404);
        }

        $this->eventModel->delete($id);
        ResponseService::success('Event deleted successfully');
    }

    // POST /api/events/{id}/register - Register for event
    public function register(int $id): void
    {
        $event = $this->eventModel->find($id);
        if (!$event) {
            ResponseService::error('Event not found', 404);
        }

        $data = Request::body();
        $authUser = null;

        try {
            $authUser = \App\Middleware\AuthMiddleware::handle();
        } catch (\Exception $e) {
            // Guest registration
        }

        $validator = new Validator($data);
        $validator->required('name')->min('name', 2)
                  ->required('email')->email('email');

        if (!$validator->validate()) {
            ResponseService::error('Validation failed', 422, $validator->errors());
        }

        $regData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'ticket_type' => $data['ticket_type'] ?? 'general',
            'payment_status' => $event['ticket_price'] > 0 ? 'pending' : 'free'
        ];

        if ($authUser) {
            $regData['user_id'] = $authUser->id;
        }

        $this->eventModel->registerAttendee($id, $regData);
        $this->eventModel->incrementRegistered($id);

        ResponseService::success('Registration successful', [
            'event' => $event['title'],
            'status' => $regData['payment_status']
        ]);
    }
}