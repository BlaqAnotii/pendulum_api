<?php
/**
 * PENDULUM360 - Advert Controller
 * Manages advertisements
 */

namespace App\Controllers;

use App\Models\Advert;
use App\Services\ResponseService;
use App\Services\UploadService;
use App\Helpers\Validator;
use App\Helpers\Request;
use App\Middleware\PermissionMiddleware;

require_once __DIR__ . '/../../app/Models/Advert.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Services/UploadService.php';
require_once __DIR__ . '/../../app/Helpers/Validator.php';
require_once __DIR__ . '/../../app/Helpers/Request.php';
require_once __DIR__ . '/../../app/Middleware/PermissionMiddleware.php';

class AdvertController
{
    private Advert $advertModel;

    public function __construct()
    {
        $this->advertModel = new Advert();
    }

    // GET /api/adverts - List all adverts (admin)
    public function index(): void
    {
        PermissionMiddleware::check('manage_ads');

        $page = (int) Request::query('page', 1);
        $perPage = (int) Request::query('per_page', 20);

        $result = $this->advertModel->getAllWithStats($page, $perPage);

        ResponseService::paginated(
            $result['items'],
            $result['total'],
            $result['page'],
            $result['per_page']
        );
    }

    // GET /api/adverts/position/{position} - Get active adverts by position
    public function byPosition(string $position): void
    {
        $page = Request::query('page');
        $adverts = $this->advertModel->getActiveByPosition($position, $page);

        // Increment impressions
        foreach ($adverts as &$advert) {
            $this->advertModel->incrementImpression($advert['id']);
            $advert['stats'] = $this->advertModel->getStats($advert['id']);
        }

        ResponseService::success('Adverts retrieved', $adverts);
    }

    // POST /api/adverts - Create advert
    public function store(): void
    {
        PermissionMiddleware::check('manage_ads');

        $data = Request::body();

        $validator = new Validator($data);
        $validator->required('title')->min('title', 3)
                  ->required('type')->in('type', ['banner', 'sidebar', 'popup', 'native'])
                  ->required('position')->in('position', ['header', 'sidebar', 'footer', 'inline'])
                  ->required('link_url')
                  ->required('advertiser_name')
                  ->required('start_date')
                  ->required('end_date');

        if (!$validator->validate()) {
            ResponseService::error('Validation failed', 422, $validator->errors());
        }

        $advertId = $this->advertModel->createAdvert([
            'title' => $data['title'],
            'type' => $data['type'],
            'position' => $data['position'],
            'image_url' => $data['image_url'] ?? null,
            'link_url' => $data['link_url'],
            'content' => $data['content'] ?? null,
            'advertiser_name' => $data['advertiser_name'],
            'advertiser_email' => $data['advertiser_email'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'priority' => $data['priority'] ?? 0,
            'target_pages' => $data['target_pages'] ?? null
        ]);

        ResponseService::success('Advert created successfully', [
            'advert_id' => $advertId
        ], 201);
    }

    // PUT /api/adverts/{id} - Update advert
    public function update(int $id): void
    {
        PermissionMiddleware::check('manage_ads');

        $advert = $this->advertModel->find($id);
        if (!$advert) {
            ResponseService::error('Advert not found', 404);
        }

        $data = Request::body();
        $updateData = [];

        $fields = ['title', 'type', 'position', 'image_url', 'link_url', 'content', 
                   'advertiser_name', 'advertiser_email', 'start_date', 'end_date', 
                   'is_active', 'priority', 'target_pages'];
        
        foreach ($fields as $field) {
            if (isset($data[$field])) $updateData[$field] = $data[$field];
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');

        $this->advertModel->update($id, $updateData);
        ResponseService::success('Advert updated successfully');
    }

    // DELETE /api/adverts/{id} - Delete advert
    public function destroy(int $id): void
    {
        PermissionMiddleware::check('manage_ads');

        $advert = $this->advertModel->find($id);
        if (!$advert) {
            ResponseService::error('Advert not found', 404);
        }

        $this->advertModel->delete($id);
        ResponseService::success('Advert deleted successfully');
    }

    // POST /api/adverts/{id}/click - Track click
    public function trackClick(int $id): void
    {
        $advert = $this->advertModel->find($id);
        if (!$advert) {
            ResponseService::error('Advert not found', 404);
        }

        $this->advertModel->incrementClick($id);
        ResponseService::success('Click tracked');
    }

    // GET /api/adverts/{id}/stats - Get advert stats
    public function stats(int $id): void
    {
        PermissionMiddleware::check('manage_ads');

        $stats = $this->advertModel->getStats($id);
        ResponseService::success('Advert stats', $stats);
    }
}