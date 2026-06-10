<?php
/**
 * PENDULUM360 - Upload Service
 * Handles file uploads with validation
 */

namespace App\Services;

require_once __DIR__ . '/../../config/Config.php';

class UploadService
{
    public static function uploadImage(array $file): string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('Upload failed with error code: ' . $file['error']);
        }

        if ($file['size'] > \Config::$UPLOAD_MAX_SIZE) {
            throw new \Exception('File too large. Max size: ' . (\Config::$UPLOAD_MAX_SIZE / 1024 / 1024) . 'MB');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, \Config::$UPLOAD_ALLOWED_TYPES)) {
            throw new \Exception('Invalid file type. Allowed: ' . implode(', ', \Config::$UPLOAD_ALLOWED_EXTENSIONS));
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('pendulum_', true) . '.' . strtolower($extension);
        $destination = \Config::$UPLOAD_PATH . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new \Exception('Failed to move uploaded file');
        }

        return $filename;
    }

    public static function deleteImage(string $filename): bool
    {
        $path = \Config::$UPLOAD_PATH . $filename;
        if (file_exists($path)) {
            return unlink($path);
        }
        return false;
    }

    public static function getImageUrl(string $filename): string
    {
        return \Config::$BASE_URL . '/storage/uploads/' . $filename;
    }
}