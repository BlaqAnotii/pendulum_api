<?php
/**
 * PENDULUM360 - Custom JWT Service
 * Pure PHP implementation - No external dependencies
 */

namespace App\Services;

require_once __DIR__ . '/../../config/Config.php';

class JwtService
{
    public static function generateToken(array $user): string
    {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $time = time();
        
        $payload = json_encode([
            'iss' => \Config::$APP_NAME,
            'iat' => $time,
            'exp' => $time + \Config::$JWT_EXPIRATION,
            'sub' => $user['id'],
            'id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'fullname' => $user['fullname'] ?? ''
        ]);

        $base64Header = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64Payload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));

        $signature = hash_hmac('sha256', "$base64Header.$base64Payload", \Config::$JWT_SECRET, true);
        $base64Signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

        return "$base64Header.$base64Payload.$base64Signature";
    }

    public static function verify(string $token): object
    {
        $parts = explode('.', $token);
        
        if (count($parts) !== 3) {
            throw new \Exception('Invalid token format');
        }

        [$base64Header, $base64Payload, $base64Signature] = $parts;

        $signature = hash_hmac('sha256', "$base64Header.$base64Payload", \Config::$JWT_SECRET, true);
        $expectedSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
        
        if (!hash_equals($expectedSignature, $base64Signature)) {
            throw new \Exception('Invalid token signature');
        }

        $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $base64Payload)));
        
        if (!$payload) {
            throw new \Exception('Invalid token payload');
        }

        if (isset($payload->exp) && $payload->exp < time()) {
            throw new \Exception('Token has expired');
        }

        return $payload;
    }

    public static function extractToken(): ?string
    {
        $headers = getallheaders();
        $auth = $headers['Authorization'] ?? '';
        
        if (strpos($auth, 'Bearer ') === 0) {
            return substr($auth, 7);
        }
        
        return null;
    }
}