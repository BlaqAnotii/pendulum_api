<?php
/**
 * PENDULUM360 - Article Controller
 * Full CRUD for articles
 */

namespace App\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Services\ResponseService;
use App\Services\UploadService;
use App\Helpers\Validator;
use App\Helpers\Request;
use App\Helpers\Utils;
use App\Middleware\PermissionMiddleware;

require_once __DIR__ . '/../../app/Models/Article.php';
require_once __DIR__ . '/../../app/Models/Category.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Services/UploadService.php';
require_once __DIR__ . '/../../app/Helpers/Validator.php';
require_once __DIR__ . '/../../app/Helpers/Request.php';
require_once __DIR__ . '/../../app/Helpers/Utils.php';
require_once __DIR__ . '/../../app/Middleware/PermissionMiddleware.php';

class ArticleController
{
    private Article $articleModel;
    private Category $categoryModel;

    public function __construct()
    {
        $this->articleModel = new Article();
        $this->categoryModel = new Category();
    }

    // GET /api/articles - List all published articles
    public function index(): void
    {
        $page = (int) Request::query('page', 1);
        $perPage = (int) Request::query('per_page', 10);
        $categoryId = Request::query('category_id');
        $search = Request::query('search');
        $featured = Request::query('featured');
        $breaking = Request::query('breaking');

        $filters = [];
        if ($categoryId) $filters['category_id'] = (int) $categoryId;
        if ($search) $filters['search'] = $search;
        if ($featured) $filters['is_featured'] = true;
        if ($breaking) $filters['is_breaking'] = true;

        $result = $this->articleModel->getPublished($filters, $page, $perPage);

        ResponseService::paginated(
            $result['items'],
            $result['total'],
            $result['page'],
            $result['per_page']
        );
    }

    // GET /api/articles/{slug} - Get single article
    public function show(string $slug): void
    {
        $article = $this->articleModel->findBySlug($slug);

        if (!$article) {
            ResponseService::error('Article not found', 404);
        }

        // Increment views
        $this->articleModel->incrementViews($article['id']);

        // Get related articles
        $related = $this->articleModel->getRelated(
            $article['id'],
            $article['category_id'],
            4
        );

        $article['related_articles'] = $related;

        ResponseService::success('Article retrieved', $article);
    }

    // GET /api/articles/trending - Get trending articles
    public function trending(): void
    {
        $limit = (int) Request::query('limit', 5);
        $articles = $this->articleModel->getTrending($limit);
        ResponseService::success('Trending articles', $articles);
    }

    // GET /api/articles/breaking - Get breaking news
    public function breaking(): void
    {
        $limit = (int) Request::query('limit', 5);
        $articles = $this->articleModel->getBreakingNews($limit);
        ResponseService::success('Breaking news', $articles);
    }

    // POST /api/articles - Create article
    public function store(): void
    {
        PermissionMiddleware::check('create_article');
        $authUser = \App\Middleware\AuthMiddleware::handle();

        $data = Request::body();

        // Validate
        $validator = new Validator($data);
        $validator->required('title')->min('title', 5)->max('title', 200)
                  ->required('content')->min('content', 50)
                  ->required('category_id')->numeric('category_id');

        if (!$validator->validate()) {
            ResponseService::error('Validation failed', 422, $validator->errors());
        }

        // Verify category exists
        $category = $this->categoryModel->find((int) $data['category_id']);
        if (!$category) {
            ResponseService::error('Category not found', 404);
        }

        // Generate slug
        $slug = Utils::generateUniqueSlug($data['title'], function($s) {
            return (bool) $this->articleModel->findBySlug($s);
        });

        // Calculate reading time
        $readingTime = Utils::readingTime($data['content']);

        // Create article
        $articleId = $this->articleModel->createArticle([
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?? Utils::truncate(strip_tags($data['content']), 200),
            'content' => $data['content'],
            'featured_image' => $data['featured_image'] ?? null,
            'category_id' => (int) $data['category_id'],
            'author_id' => $authUser->id,
            'status' => $data['status'] ?? 'draft',
            'is_featured' => $data['is_featured'] ?? 0,
            'is_breaking' => $data['is_breaking'] ?? 0,
            'reading_time' => $readingTime
        ]);

        ResponseService::success('Article created successfully', [
            'article_id' => $articleId,
            'slug' => $slug
        ], 201);
    }

    // PUT /api/articles/{id} - Update article
    public function update(int $id): void
    {
        $authUser = \App\Middleware\AuthMiddleware::handle();
        $article = $this->articleModel->find($id);

        if (!$article) {
            ResponseService::error('Article not found', 404);
        }

        // Check permissions
        $canEditAny = in_array($authUser->role, ['super_admin', 'editor']);
        $canEditOwn = $article['author_id'] == $authUser->role;

        if (!$canEditAny && !($canEditOwn && $authUser->role === 'journalist')) {
            ResponseService::error('You can only edit your own articles', 403);
        }

        $data = Request::body();
        $updateData = [];

        if (isset($data['title'])) {
            $updateData['title'] = $data['title'];
            $updateData['slug'] = Utils::generateUniqueSlug($data['title'], function($s) use ($id) {
                $existing = $this->articleModel->findBySlug($s);
                return $existing && $existing['id'] != $id;
            });
        }

        if (isset($data['content'])) {
            $updateData['content'] = $data['content'];
            $updateData['reading_time'] = Utils::readingTime($data['content']);
        }

        if (isset($data['excerpt'])) $updateData['excerpt'] = $data['excerpt'];
        if (isset($data['featured_image'])) $updateData['featured_image'] = $data['featured_image'];
        if (isset($data['category_id'])) $updateData['category_id'] = $data['category_id'];
        if (isset($data['status'])) $updateData['status'] = $data['status'];
        if (isset($data['is_featured'])) $updateData['is_featured'] = $data['is_featured'];
        if (isset($data['is_breaking'])) $updateData['is_breaking'] = $data['is_breaking'];

        $this->articleModel->updateArticle($id, $updateData);

        ResponseService::success('Article updated successfully');
    }

    // DELETE /api/articles/{id} - Delete article
    public function destroy(int $id): void
    {
        PermissionMiddleware::check('delete_article');

        $article = $this->articleModel->find($id);
        if (!$article) {
            ResponseService::error('Article not found', 404);
        }

        // Delete featured image if exists
        if (!empty($article['featured_image'])) {
            UploadService::deleteImage($article['featured_image']);
        }

        $this->articleModel->delete($id);
        ResponseService::success('Article deleted successfully');
    }

    // GET /api/articles/author/{id} - Get articles by author
    public function byAuthor(int $authorId): void
    {
        $page = (int) Request::query('page', 1);
        $perPage = (int) Request::query('per_page', 10);

        $result = $this->articleModel->getByAuthor($authorId, $page, $perPage);

        ResponseService::paginated(
            $result['items'],
            $result['total'],
            $result['page'],
            $result['per_page']
        );
    }
}