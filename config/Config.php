<?php
// App Config
/**
 * PENDULUM360 - Application Configuration
 * No Composer - Pure PHP Implementation
 */

class Config
{
    // Database
    public static string $DB_HOST = 'localhost';
    public static int $DB_PORT = 3306;
    public static string $DB_NAME = 'pendulum360';
    public static string $DB_USER = 'root';
    public static string $DB_PASSWORD = '';
    public static string $DB_CHARSET = 'utf8mb4';

    // JWT
    public static string $JWT_SECRET = 'pendulum360_secret_key_change_in_production_2026';
    public static int $JWT_EXPIRATION = 86400; // 24 hours

    // App
    public static string $APP_NAME = 'PENDULUM360';
    public static string $APP_ENV = 'development';
    public static bool $APP_DEBUG = true;
    public static string $BASE_URL = 'http://localhost/pendulum360_api';

    // Upload
    public static int $UPLOAD_MAX_SIZE = 5242880; // 5MB
    public static array $UPLOAD_ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    public static array $UPLOAD_ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    public static string $UPLOAD_PATH = __DIR__ . '/../storage/uploads/';

    // News APIs
    public static string $NEWS_DATA_API_KEY = '';
    public static string $GNEWS_API_KEY = '';

    // CORS
    public static array $ALLOWED_ORIGINS = ['http://localhost:3000', 'http://localhost:5173'];
}