<?php
/**
 * PENDULUM360 - Utils Helper
 * Common utility functions
 */

namespace App\Helpers;

class Utils
{
    public static function slugify(string $text): string
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);

        return empty($text) ? 'n-a' : $text;
    }

    public static function generateUniqueSlug(string $text, callable $existsChecker): string
    {
        $slug = self::slugify($text);
        $originalSlug = $slug;
        $counter = 1;

        while ($existsChecker($slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public static function formatDate(string $date): string
    {
        return date('F j, Y', strtotime($date));
    }

    public static function formatDateTime(string $date): string
    {
        return date('F j, Y \a\t g:i A', strtotime($date));
    }

    public static function readingTime(string $content): int
    {
        $wordCount = str_word_count(strip_tags($content));
        return max(1, (int) ceil($wordCount / 200));
    }

    public static function truncate(string $text, int $length = 150): string
    {
        if (strlen($text) <= $length) {
            return $text;
        }

        return substr($text, 0, $length) . '...';
    }

    public static function sanitize(string $text): string
    {
        return htmlspecialchars(strip_tags($text), ENT_QUOTES, 'UTF-8');
    }

    public static function generateRandomString(int $length = 10): string
    {
        return bin2hex(random_bytes($length / 2));
    }

    public static function logError(string $message): void
    {
        $logFile = __DIR__ . '/../../storage/logs/error.log';
        $date = date('Y-m-d H:i:s');
        $entry = "[$date] $message" . PHP_EOL;
        error_log($entry, 3, $logFile);
    }
}