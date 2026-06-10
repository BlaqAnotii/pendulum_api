<?php
/**
 * PENDULUM360 - Video Controller
 * Manages video content
 */

namespace App\Controllers;

use App\Models\Video;
use App\Services\ResponseService;
use App\Helpers\Validator;
use App\Helpers\Request;
use App\Helpers\Utils;
use App\Middleware\PermissionMiddleware;

require_once __DIR__ . '/../../app/Models/Video.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Helpers/Validator.php';
require_once __DIR__ . '/../../app/Helpers/Request.php';
require_once __DIR__ . '/../../app/Helpers/Utils.php';
require_once __DIR__ . '/../../app/Middleware/PermissionMiddleware.php';

class VideoController
{
    private Video $videoModel;

    public function __construct()
    {
        $this->videoModel = new Video();
    }

    // GET /api/videos - List videos
    public function index(): void
    {
        $page = (int) Request::query('page', 1);
        $perPage = (int) Request::query('per_page', 12);
        $category = Request::query('category');

        $result = $this->videoModel->getPublished($page, $perPage, $category);

        ResponseService::paginated(
            $result['items'],
            $result['total'],
            $result['page'],
            $result['per_page']
        );
    }

    // GET /api/videos/featured - Get featured videos
    public function featured(): void
    {
        $limit = (int) Request::query('limit', 5);
        $videos = $this->videoModel->getFeatured($limit);
        ResponseService::success('Featured videos', $videos);
    }

    // GET /api/videos/live - Get live streams
    public function live(): void
    {
        $videos = $this->videoModel->getLiveStreams();
        ResponseService::success('Live streams', $videos);
    }

    // GET /api/videos/categories - Get video categories
    public function categories(): void
    {
        $categories = $this->videoModel->getCategories();
        ResponseService::success('Video categories', $categories);
    }

    // GET /api/videos/{slug} - Get single video
    public function show(string $slug): void
    {
        $video = $this->videoModel->findBySlug($slug);

        if (!$video) {
            ResponseService::error('Video not found', 404);
        }

        $this->videoModel->incrementViews($video['id']);
        ResponseService::success('Video retrieved', $video);
    }

    // POST /api/videos - Create video
    public function store(): void
    {
        PermissionMiddleware::check('create_article');
        $data = Request::body();

        $validator = new Validator($data);
        $validator->required('title')->min('title', 3)
                  ->required('video_url')
                  ->required('video_type')->in('video_type', ['youtube', 'vimeo', 'direct']);

        if (!$validator->validate()) {
            ResponseService::error('Validation failed', 422, $validator->errors());
        }

        $slug = Utils::generateUniqueSlug($data['title'], function($s) {
            return (bool) (new Video())->findBySlug($s);
        });

        $videoId = $this->videoModel->createVideo([
            'title' => $data['title'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'thumbnail_url' => $data['thumbnail_url'] ?? null,
            'video_url' => $data['video_url'],
            'video_type' => $data['video_type'],
            'duration' => $data['duration'] ?? null,
            'category' => $data['category'] ?? 'general',
            'tags' => $data['tags'] ?? null,
            'is_featured' => $data['is_featured'] ?? 0,
            'is_live' => $data['is_live'] ?? 0,
            'status' => $data['status'] ?? 'published'
        ]);

        ResponseService::success('Video created successfully', [
            'video_id' => $videoId,
            'slug' => $slug
        ], 201);
    }

    // PUT /api/videos/{id} - Update video
    public function update(int $id): void
    {
        PermissionMiddleware::check('create_article');

        $video = $this->videoModel->find($id);
        if (!$video) {
            ResponseService::error('Video not found', 404);
        }

        $data = Request::body();
        $updateData = [];

        $fields = ['title', 'slug', 'description', 'thumbnail_url', 'video_url', 'video_type',
                   'duration', 'category', 'tags', 'is_featured', 'is_live', 'status'];
        
        foreach ($fields as $field) {
            if (isset($data[$field])) $updateData[$field] = $data[$field];
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');
        $this->videoModel->update($id, $updateData);

        ResponseService::success('Video updated successfully');
    }

    // DELETE /api/videos/{id} - Delete video
    public function destroy(int $id): void
    {
        PermissionMiddleware::check('delete_article');

        $video = $this->videoModel->find($id);
        if (!$video) {
            ResponseService::error('Video not found', 404);
        }

        $this->videoModel->delete($id);
        ResponseService::success('Video deleted successfully');
    }
}