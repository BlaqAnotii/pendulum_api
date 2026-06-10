<?php
/**
 * PENDULUM360 - API Routes
 * Fixed route definitions with proper ordering and regex
 */

require_once __DIR__ . '/../config/Config.php';
require_once __DIR__ . '/../app/Services/ResponseService.php';

use App\Services\ResponseService;

// Set CORS headers
ResponseService::setCorsHeaders();

// Parse request URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace('/pendulum360_api/public', '', $uri);
$uri = rtrim($uri, '/'); // Remove trailing slash
if (empty($uri)) $uri = '/';
$method = $_SERVER['REQUEST_METHOD'];

// Route definitions - ORDER MATTERS! More specific routes first
$routes = [
    // ==================== AUTH ROUTES ====================
    'POST /api/auth/register' => ['App\Controllers\AuthController', 'register'],
    'POST /api/auth/login' => ['App\Controllers\AuthController', 'login'],
    'GET /api/auth/me' => ['App\Controllers\AuthController', 'me'],
    'PUT /api/auth/profile' => ['App\Controllers\AuthController', 'updateProfile'],

    // ==================== ARTICLE ROUTES ====================
    // Specific article routes FIRST (before generic slug)
    'GET /api/articles/trending' => ['App\Controllers\ArticleController', 'trending'],
    'GET /api/articles/breaking' => ['App\Controllers\ArticleController', 'breaking'],
    'GET /api/articles/author/(\d+)' => ['App\Controllers\ArticleController', 'byAuthor'],
    
    // Article CRUD
    'GET /api/articles' => ['App\Controllers\ArticleController', 'index'],
    'POST /api/articles' => ['App\Controllers\ArticleController', 'store'],
    
    // Article by slug or ID - MUST be after specific routes
    'GET /api/articles/([a-zA-Z0-9\-]+)' => ['App\Controllers\ArticleController', 'show'],
    'PUT /api/articles/(\d+)' => ['App\Controllers\ArticleController', 'update'],
    'DELETE /api/articles/(\d+)' => ['App\Controllers\ArticleController', 'destroy'],

    // ==================== COMMENT ROUTES ====================
    'GET /api/articles/(\d+)/comments' => ['App\Controllers\CommentController', 'index'],
    'POST /api/articles/(\d+)/comments' => ['App\Controllers\CommentController', 'store'],
    'GET /api/comments/pending' => ['App\Controllers\CommentController', 'pending'],
    'PUT /api/comments/(\d+)/approve' => ['App\Controllers\CommentController', 'approve'],
    'DELETE /api/comments/(\d+)' => ['App\Controllers\CommentController', 'destroy'],

    // ==================== REACTION ROUTES ====================
    'POST /api/articles/(\d+)/react' => ['App\Controllers\ReactionController', 'react'],
    'GET /api/articles/(\d+)/reactions' => ['App\Controllers\ReactionController', 'counts'],
    'GET /api/user/bookmarks' => ['App\Controllers\ReactionController', 'bookmarks'],
    'GET /api/user/reactions' => ['App\Controllers\ReactionController', 'myReactions'],

    // ==================== CATEGORY ROUTES ====================
    'GET /api/categories' => ['App\Controllers\CategoryController', 'index'],
    'POST /api/categories' => ['App\Controllers\CategoryController', 'store'],
    'GET /api/categories/([a-zA-Z0-9\-]+)' => ['App\Controllers\CategoryController', 'show'],
    'PUT /api/categories/(\d+)' => ['App\Controllers\CategoryController', 'update'],
    'DELETE /api/categories/(\d+)' => ['App\Controllers\CategoryController', 'destroy'],

    // ==================== UPLOAD ROUTES ====================
    'POST /api/upload/image' => ['App\Controllers\UploadController', 'image'],
    'POST /api/upload/ckeditor' => ['App\Controllers\UploadController', 'ckeditor'],

    // ==================== ADVERT ROUTES ====================
    'GET /api/adverts' => ['App\Controllers\AdvertController', 'index'],
    'POST /api/adverts' => ['App\Controllers\AdvertController', 'store'],
    'GET /api/adverts/position/([a-zA-Z]+)' => ['App\Controllers\AdvertController', 'byPosition'],
    'PUT /api/adverts/(\d+)' => ['App\Controllers\AdvertController', 'update'],
    'DELETE /api/adverts/(\d+)' => ['App\Controllers\AdvertController', 'destroy'],
    'POST /api/adverts/(\d+)/click' => ['App\Controllers\AdvertController', 'trackClick'],
    'GET /api/adverts/(\d+)/stats' => ['App\Controllers\AdvertController', 'stats'],

    // ==================== PODCAST ROUTES ====================
    'GET /api/podcasts/featured' => ['App\Controllers\PodcastController', 'featured'],
    'GET /api/podcasts/trending' => ['App\Controllers\PodcastController', 'trending'],
    'GET /api/podcasts/categories' => ['App\Controllers\PodcastController', 'categories'],
    'GET /api/podcasts' => ['App\Controllers\PodcastController', 'index'],
    'POST /api/podcasts' => ['App\Controllers\PodcastController', 'store'],
    'GET /api/podcasts/([a-zA-Z0-9\-]+)' => ['App\Controllers\PodcastController', 'show'],
    'PUT /api/podcasts/(\d+)' => ['App\Controllers\PodcastController', 'update'],
    'DELETE /api/podcasts/(\d+)' => ['App\Controllers\PodcastController', 'destroy'],
    'POST /api/podcasts/(\d+)/play' => ['App\Controllers\PodcastController', 'trackPlay'],
    'POST /api/podcasts/(\d+)/download' => ['App\Controllers\PodcastController', 'trackDownload'],

    // ==================== VIDEO ROUTES ====================
    'GET /api/videos/featured' => ['App\Controllers\VideoController', 'featured'],
    'GET /api/videos/live' => ['App\Controllers\VideoController', 'live'],
    'GET /api/videos/categories' => ['App\Controllers\VideoController', 'categories'],
    'GET /api/videos' => ['App\Controllers\VideoController', 'index'],
    'POST /api/videos' => ['App\Controllers\VideoController', 'store'],
    'GET /api/videos/([a-zA-Z0-9\-]+)' => ['App\Controllers\VideoController', 'show'],
    'PUT /api/videos/(\d+)' => ['App\Controllers\VideoController', 'update'],
    'DELETE /api/videos/(\d+)' => ['App\Controllers\VideoController', 'destroy'],

    // ==================== EVENT ROUTES ====================
    'GET /api/events/featured' => ['App\Controllers\EventController', 'featured'],
    'GET /api/events' => ['App\Controllers\EventController', 'index'],
    'POST /api/events' => ['App\Controllers\EventController', 'store'],
    'GET /api/events/([a-zA-Z0-9\-]+)' => ['App\Controllers\EventController', 'show'],
    'PUT /api/events/(\d+)' => ['App\Controllers\EventController', 'update'],
    'DELETE /api/events/(\d+)' => ['App\Controllers\EventController', 'destroy'],
    'POST /api/events/(\d+)/register' => ['App\Controllers\EventController', 'register'],

    // ==================== NEWSLETTER ROUTES ====================
    'POST /api/newsletter/subscribe' => ['App\Controllers\NewsletterController', 'subscribe'],
    'POST /api/newsletter/unsubscribe' => ['App\Controllers\NewsletterController', 'unsubscribe'],
    'GET /api/newsletter/verify/([a-zA-Z0-9]+)' => ['App\Controllers\NewsletterController', 'verify'],
    'GET /api/newsletter/stats' => ['App\Controllers\NewsletterController', 'stats'],
    'GET /api/newsletter/subscribers' => ['App\Controllers\NewsletterController', 'subscribers'],
    'GET /api/newsletter/export' => ['App\Controllers\NewsletterController', 'export'],

    // ==================== NOTIFICATION ROUTES ====================
    'GET /api/notifications/unread-count' => ['App\Controllers\NotificationController', 'unreadCount'],
    'PUT /api/notifications/read-all' => ['App\Controllers\NotificationController', 'markAllRead'],
    'GET /api/notifications' => ['App\Controllers\NotificationController', 'index'],
    'PUT /api/notifications/(\d+)/read' => ['App\Controllers\NotificationController', 'markRead'],
    'DELETE /api/notifications/(\d+)' => ['App\Controllers\NotificationController', 'destroy'],

    // ==================== NEWS IMPORT ROUTES ====================
    'GET /api/news/import/nigeria' => ['App\Controllers\NewsController', 'importNigeria'],
    'GET /api/news/import/world' => ['App\Controllers\NewsController', 'importWorld'],
];

// Match route
$matched = false;
foreach ($routes as $route => $handler) {
    list($routeMethod, $routePath) = explode(' ', $route, 2);
    
    if ($routeMethod !== $method) {
        continue;
    }

    $pattern = '#^' . $routePath . '$#';
    
    if (preg_match($pattern, $uri, $matches)) {
        $matched = true;
        array_shift($matches); // Remove full match

        $controllerClass = $handler[0];
        $methodName = $handler[1];

        // Load controller file
        $controllerFile = str_replace('App\\Controllers\\', '', $controllerClass);
        $controllerPath = __DIR__ . '/../app/Controllers/' . $controllerFile . '.php';
        
        if (!file_exists($controllerPath)) {
            ResponseService::error('Controller not found: ' . $controllerFile, 500);
        }
        
        require_once $controllerPath;

        $controller = new $controllerClass();
        
        if (!empty($matches)) {
            call_user_func_array([$controller, $methodName], $matches);
        } else {
            $controller->$methodName();
        }
        break;
    }
}

if (!$matched) {
    ResponseService::error('Route not found: ' . $method . ' ' . $uri, 404);
}