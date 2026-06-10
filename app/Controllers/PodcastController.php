<?php
/**
 * PENDULUM360 - Podcast Controller
 * Manages podcast episodes
 */

namespace App\Controllers;

use App\Models\Podcast;
use App\Services\ResponseService;
use App\Helpers\Validator;
use App\Helpers\Request;
use App\Helpers\Utils;
use App\Middleware\PermissionMiddleware;

require_once __DIR__ . '/../../app/Models/Podcast.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Helpers/Validator.php';
require_once __DIR__ . '/../../app/Helpers/Request.php';
require_once __DIR__ . '/../../app/Helpers/Utils.php';
require_once __DIR__ . '/../../app/Middleware/PermissionMiddleware.php';

class PodcastController
{
    private Podcast $podcastModel;

    public function __construct()
    {
        $this->podcastModel = new Podcast();
    }

    // GET /api/podcasts - List podcasts
    public function index(): void
    {
        $page = (int) Request::query('page', 1);
        $perPage = (int) Request::query('per_page', 10);
        $category = Request::query('category');

        $result = $this->podcastModel->getPublished($page, $perPage, $category);

        ResponseService::paginated(
            $result['items'],
            $result['total'],
            $result['page'],
            $result['per_page']
        );
    }

    // GET /api/podcasts/featured - Get featured podcasts
    public function featured(): void
    {
        $limit = (int) Request::query('limit', 5);
        $podcasts = $this->podcastModel->getFeatured($limit);
        ResponseService::success('Featured podcasts', $podcasts);
    }

    // GET /api/podcasts/trending - Get trending podcasts
    public function trending(): void
    {
        $limit = (int) Request::query('limit', 10);
        $podcasts = $this->podcastModel->getTrending($limit);
        ResponseService::success('Trending podcasts', $podcasts);
    }

    // GET /api/podcasts/categories - Get podcast categories
    public function categories(): void
    {
        $categories = $this->podcastModel->getCategories();
        ResponseService::success('Podcast categories', $categories);
    }

    // GET /api/podcasts/{slug} - Get single podcast
    public function show(string $slug): void
    {
        $podcast = $this->podcastModel->findBySlug($slug);

        if (!$podcast) {
            ResponseService::error('Podcast not found', 404);
        }

        ResponseService::success('Podcast retrieved', $podcast);
    }

    // POST /api/podcasts - Create podcast
    public function store(): void
    {
        PermissionMiddleware::check('create_article');
        $data = Request::body();

        $validator = new Validator($data);
        $validator->required('title')->min('title', 3)
                  ->required('audio_url')
                  ->required('category');

        if (!$validator->validate()) {
            ResponseService::error('Validation failed', 422, $validator->errors());
        }

        $slug = Utils::generateUniqueSlug($data['title'], function($s) {
            return (bool) (new Podcast())->findBySlug($s);
        });

        $podcastId = $this->podcastModel->createPodcast([
            'title' => $data['title'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'cover_image' => $data['cover_image'] ?? null,
            'audio_url' => $data['audio_url'],
            'duration' => $data['duration'] ?? null,
            'file_size' => $data['file_size'] ?? null,
            'category' => $data['category'],
            'tags' => $data['tags'] ?? null,
            'host' => $data['host'] ?? null,
            'guests' => $data['guests'] ?? null,
            'transcript' => $data['transcript'] ?? null,
            'is_featured' => $data['is_featured'] ?? 0,
            'is_premium' => $data['is_premium'] ?? 0,
            'status' => $data['status'] ?? 'published'
        ]);

        ResponseService::success('Podcast created successfully', [
            'podcast_id' => $podcastId,
            'slug' => $slug
        ], 201);
    }

    // PUT /api/podcasts/{id} - Update podcast
    public function update(int $id): void
    {
        PermissionMiddleware::check('create_article');

        $podcast = $this->podcastModel->find($id);
        if (!$podcast) {
            ResponseService::error('Podcast not found', 404);
        }

        $data = Request::body();
        $updateData = [];

        $fields = ['title', 'slug', 'description', 'cover_image', 'audio_url', 'duration',
                   'file_size', 'category', 'tags', 'host', 'guests', 'transcript',
                   'is_featured', 'is_premium', 'status'];
        
        foreach ($fields as $field) {
            if (isset($data[$field])) $updateData[$field] = $data[$field];
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');
        $this->podcastModel->update($id, $updateData);

        ResponseService::success('Podcast updated successfully');
    }

    // DELETE /api/podcasts/{id} - Delete podcast
    public function destroy(int $id): void
    {
        PermissionMiddleware::check('delete_article');

        $podcast = $this->podcastModel->find($id);
        if (!$podcast) {
            ResponseService::error('Podcast not found', 404);
        }

        $this->podcastModel->delete($id);
        ResponseService::success('Podcast deleted successfully');
    }

    // POST /api/podcasts/{id}/play - Track play
    public function trackPlay(int $id): void
    {
        $podcast = $this->podcastModel->find($id);
        if (!$podcast) {
            ResponseService::error('Podcast not found', 404);
        }

        $this->podcastModel->incrementPlays($id);
        ResponseService::success('Play tracked');
    }

    // POST /api/podcasts/{id}/download - Track download
    public function trackDownload(int $id): void
    {
        $podcast = $this->podcastModel->find($id);
        if (!$podcast) {
            ResponseService::error('Podcast not found', 404);
        }

        $this->podcastModel->incrementDownloads($id);
        ResponseService::success('Download tracked');
    }
}