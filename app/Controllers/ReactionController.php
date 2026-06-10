<?php
/**
 * PENDULUM360 - Reaction Controller
 * Handles likes, bookmarks, and reactions
 */

namespace App\Controllers;

use App\Models\Reaction;
use App\Models\Article;
use App\Services\ResponseService;
use App\Helpers\Request;

require_once __DIR__ . '/../../app/Models/Reaction.php';
require_once __DIR__ . '/../../app/Models/Article.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Helpers/Request.php';

class ReactionController
{
    private Reaction $reactionModel;
    private Article $articleModel;

    public function __construct()
    {
        $this->reactionModel = new Reaction();
        $this->articleModel = new Article();
    }

    // POST /api/articles/{id}/react - Toggle reaction
    public function react(int $articleId): void
    {
        $authUser = \App\Middleware\AuthMiddleware::handle();
        $data = Request::body();

        $type = $data['type'] ?? 'like';
        $allowedTypes = ['like', 'love', 'wow', 'sad', 'angry', 'bookmark'];

        if (!in_array($type, $allowedTypes)) {
            ResponseService::error('Invalid reaction type', 400);
        }

        $article = $this->articleModel->find($articleId);
        if (!$article) {
            ResponseService::error('Article not found', 404);
        }

        $result = $this->reactionModel->toggleReaction($articleId, $authUser->id, $type);

        ResponseService::success('Reaction updated', $result);
    }

    // GET /api/articles/{id}/reactions - Get reaction counts
    public function counts(int $articleId): void
    {
        $counts = $this->reactionModel->getReactionCounts($articleId);
        ResponseService::success('Reaction counts', $counts);
    }

    // GET /api/user/bookmarks - Get user bookmarks
    public function bookmarks(): void
    {
        $authUser = \App\Middleware\AuthMiddleware::handle();
        $page = (int) Request::query('page', 1);
        $perPage = (int) Request::query('per_page', 10);

        $result = $this->reactionModel->getUserBookmarks($authUser->id, $page, $perPage);

        ResponseService::paginated(
            $result['items'],
            $result['total'],
            $result['page'],
            $result['per_page']
        );
    }

    // GET /api/user/reactions - Get user's reactions for articles
    public function myReactions(): void
    {
        $authUser = \App\Middleware\AuthMiddleware::handle();
        $articleId = (int) Request::query('article_id');

        if (!$articleId) {
            ResponseService::error('Article ID required', 400);
        }

        $reactions = $this->reactionModel->getUserReactions($authUser->id, $articleId);
        ResponseService::success('User reactions', $reactions);
    }
}