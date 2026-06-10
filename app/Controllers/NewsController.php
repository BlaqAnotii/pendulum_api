<?php
/**
 * PENDULUM360 - News Controller
 * Handles news import from external APIs
 */

namespace App\Controllers;

use App\Services\NewsImportService;
use App\Services\ResponseService;
use App\Middleware\PermissionMiddleware;

require_once __DIR__ . '/../../app/Services/NewsImportService.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Middleware/PermissionMiddleware.php';

class NewsController
{
    private NewsImportService $newsService;

    public function __construct()
    {
        $this->newsService = new NewsImportService();
    }

    // GET /api/news/import/nigeria - Import Nigeria news
    public function importNigeria(): void
    {
        PermissionMiddleware::check('import_news');

        $articles = $this->newsService->importNigeriaNews();

        ResponseService::success('Nigeria news imported', [
            'count' => count($articles),
            'articles' => $articles
        ]);
    }

    // GET /api/news/import/world - Import world news
    public function importWorld(): void
    {
        PermissionMiddleware::check('import_news');

        $articles = $this->newsService->importWorldNews();

        ResponseService::success('World news imported', [
            'count' => count($articles),
            'articles' => $articles
        ]);
    }
}