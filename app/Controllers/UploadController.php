<?php
/**
 * PENDULUM360 - Upload Controller
 * Handles image uploads
 */

namespace App\Controllers;

use App\Services\ResponseService;
use App\Services\UploadService;
use App\Helpers\Request;

require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Services/UploadService.php';
require_once __DIR__ . '/../../app/Helpers/Request.php';

class UploadController
{
    // POST /api/upload/image - Upload image
    public function image(): void
    {
        \App\Middleware\AuthMiddleware::handle();

        if (!Request::hasFile('image')) {
            ResponseService::error('No image file provided', 400);
        }

        try {
            $file = Request::file('image');
            $filename = UploadService::uploadImage($file);
            $url = UploadService::getImageUrl($filename);

            ResponseService::success('Image uploaded successfully', [
                'filename' => $filename,
                'url' => $url
            ]);
        } catch (\Exception $e) {
            ResponseService::error($e->getMessage(), 400);
        }
    }

    // POST /api/upload/ckeditor - Upload for CKEditor
    public function ckeditor(): void
    {
        \App\Middleware\AuthMiddleware::handle();

        if (!Request::hasFile('upload')) {
            ResponseService::error('No file provided', 400);
        }

        try {
            $file = Request::file('upload');
            $filename = UploadService::uploadImage($file);
            $url = UploadService::getImageUrl($filename);

            // CKEditor expects this format
            echo json_encode([
                'uploaded' => 1,
                'fileName' => $filename,
                'url' => $url
            ]);
            exit;
        } catch (\Exception $e) {
            echo json_encode([
                'uploaded' => 0,
                'error' => ['message' => $e->getMessage()]
            ]);
            exit;
        }
    }
}