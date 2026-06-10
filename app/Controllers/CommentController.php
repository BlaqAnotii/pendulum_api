<?php
/**
 * PENDULUM360 - Comment Controller
 * Handles article comments
 */

namespace App\Controllers;

use App\Models\Comment;
use App\Models\Article;
use App\Services\ResponseService;
use App\Helpers\Validator;
use App\Helpers\Request;

require_once __DIR__ . '/../../app/Models/Comment.php';
require_once __DIR__ . '/../../app/Models/Article.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Helpers/Validator.php';
require_once __DIR__ . '/../../app/Helpers/Request.php';

class CommentController
{
    private Comment $commentModel;
    private Article $articleModel;

    public function __construct()
    {
        $this->commentModel = new Comment();
        $this->articleModel = new Article();
    }

    // GET /api/articles/{id}/comments - Get article comments
    public function index(int $articleId): void
    {
        $article = $this->articleModel->find($articleId);
        if (!$article) {
            ResponseService::error('Article not found', 404);
        }

        $comments = $this->commentModel->getByArticle($articleId);
        ResponseService::success('Comments retrieved', $comments);
    }

    // POST /api/articles/{id}/comments - Add comment
    public function store(int $articleId): void
    {
        $article = $this->articleModel->find($articleId);
        if (!$article) {
            ResponseService::error('Article not found', 404);
        }

        $data = Request::body();
        $authUser = null;

        // Try to get authenticated user
        try {
            $authUser = \App\Middleware\AuthMiddleware::handle();
        } catch (\Exception $e) {
            // Guest comment - require name and email
        }

        $validator = new Validator($data);
        $validator->required('content')->min('content', 2);

        if (!$authUser) {
            $validator->required('name')->min('name', 2)
                      ->required('email')->email('email');
        }

        if (!$validator->validate()) {
            ResponseService::error('Validation failed', 422, $validator->errors());
        }

        $commentData = [
            'article_id' => $articleId,
            'content' => $data['content'],
            'parent_id' => $data['parent_id'] ?? null
        ];

        if ($authUser) {
            $commentData['user_id'] = $authUser->id;
        } else {
            $commentData['name'] = $data['name'];
            $commentData['email'] = $data['email'];
        }

        $commentId = $this->commentModel->createComment($commentData);
        $this->commentModel->incrementArticleCommentCount($articleId);

        ResponseService::success('Comment added successfully', [
            'comment_id' => $commentId,
            'status' => 'pending_approval'
        ], 201);
    }

    // GET /api/comments/pending - Get pending comments (admin)
    public function pending(): void
    {
        \App\Middleware\PermissionMiddleware::check('manage_users');
        
        $page = (int) Request::query('page', 1);
        $perPage = (int) Request::query('per_page', 20);

        $result = $this->commentModel->getPending($page, $perPage);

        ResponseService::paginated(
            $result['items'],
            $result['total'],
            $result['page'],
            $result['per_page']
        );
    }

    // PUT /api/comments/{id}/approve - Approve comment
    public function approve(int $id): void
    {
        \App\Middleware\PermissionMiddleware::check('manage_users');

        $comment = $this->commentModel->find($id);
        if (!$comment) {
            ResponseService::error('Comment not found', 404);
        }

        $this->commentModel->approve($id);
        ResponseService::success('Comment approved');
    }

    // DELETE /api/comments/{id} - Delete comment
    public function destroy(int $id): void
    {
        $authUser = \App\Middleware\AuthMiddleware::handle();
        $comment = $this->commentModel->find($id);

        if (!$comment) {
            ResponseService::error('Comment not found', 404);
        }

        // Only admin or comment owner can delete
        $canDelete = in_array($authUser->role, ['super_admin', 'editor']) || 
                     ($comment['user_id'] == $authUser->id);

        if (!$canDelete) {
            ResponseService::error('Unauthorized', 403);
        }

        $this->commentModel->delete($id);
        ResponseService::success('Comment deleted');
    }
}