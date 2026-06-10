<?php
/**
 * PENDULUM360 - Category Controller
 * CRUD for categories
 */

namespace App\Controllers;

use App\Models\Category;
use App\Services\ResponseService;
use App\Helpers\Validator;
use App\Helpers\Request;
use App\Helpers\Utils;
use App\Middleware\PermissionMiddleware;

require_once __DIR__ . '/../../app/Models/Category.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Helpers/Validator.php';
require_once __DIR__ . '/../../app/Helpers/Request.php';
require_once __DIR__ . '/../../app/Helpers/Utils.php';
require_once __DIR__ . '/../../app/Middleware/PermissionMiddleware.php';

class CategoryController
{
    private Category $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
    }

    // GET /api/categories - List all categories
    public function index(): void
    {
        $categories = $this->categoryModel->getActive();
        ResponseService::success('Categories retrieved', $categories);
    }

    // GET /api/categories/{slug} - Get single category
    public function show(string $slug): void
    {
        $category = $this->categoryModel->findBySlug($slug);

        if (!$category) {
            ResponseService::error('Category not found', 404);
        }

        ResponseService::success('Category retrieved', $category);
    }

    // POST /api/categories - Create category
    public function store(): void
    {
        PermissionMiddleware::check('manage_categories');

        $data = Request::body();

        $validator = new Validator($data);
        $validator->required('name')->min('name', 2)->max('name', 50);

        if (!$validator->validate()) {
            ResponseService::error('Validation failed', 422, $validator->errors());
        }

        $slug = Utils::slugify($data['name']);

        if ($this->categoryModel->exists('slug', $slug)) {
            ResponseService::error('Category with this name already exists', 409);
        }

        $categoryId = $this->categoryModel->createCategory([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? '#006633',
            'icon' => $data['icon'] ?? null
        ]);

        ResponseService::success('Category created successfully', [
            'category_id' => $categoryId
        ], 201);
    }

    // PUT /api/categories/{id} - Update category
    public function update(int $id): void
    {
        PermissionMiddleware::check('manage_categories');

        $category = $this->categoryModel->find($id);
        if (!$category) {
            ResponseService::error('Category not found', 404);
        }

        $data = Request::body();
        $updateData = [];

        if (isset($data['name'])) {
            $updateData['name'] = $data['name'];
            $updateData['slug'] = Utils::slugify($data['name']);
        }
        if (isset($data['description'])) $updateData['description'] = $data['description'];
        if (isset($data['color'])) $updateData['color'] = $data['color'];
        if (isset($data['icon'])) $updateData['icon'] = $data['icon'];
        if (isset($data['is_active'])) $updateData['is_active'] = $data['is_active'];
        if (isset($data['sort_order'])) $updateData['sort_order'] = $data['sort_order'];

        $this->categoryModel->update($id, $updateData);

        ResponseService::success('Category updated successfully');
    }

    // DELETE /api/categories/{id} - Delete category
    public function destroy(int $id): void
    {
        PermissionMiddleware::check('manage_categories');

        $category = $this->categoryModel->find($id);
        if (!$category) {
            ResponseService::error('Category not found', 404);
        }

        $this->categoryModel->delete($id);
        ResponseService::success('Category deleted successfully');
    }
}