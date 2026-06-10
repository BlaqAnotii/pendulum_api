<?php
/**
 * PENDULUM360 - Auth Controller
 * Handles user registration and login
 */

namespace App\Controllers;

use App\Models\User;
use App\Services\JwtService;
use App\Services\ResponseService;
use App\Helpers\Validator;
use App\Helpers\Request;

require_once __DIR__ . '/../../app/Models/User.php';
require_once __DIR__ . '/../../app/Services/JwtService.php';
require_once __DIR__ . '/../../app/Services/ResponseService.php';
require_once __DIR__ . '/../../app/Helpers/Validator.php';
require_once __DIR__ . '/../../app/Helpers/Request.php';

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function register(): void
    {
        $data = Request::body();

        // Validate input
        $validator = new Validator($data);
        $validator->required('fullname')->min('fullname', 3)->max('fullname', 100)
                  ->required('email')->email('email')
                  ->required('password')->min('password', 6);

        if (!$validator->validate()) {
            ResponseService::error('Validation failed', 422, $validator->errors());
        }

        // Check if email exists
        if ($this->userModel->findByEmail($data['email'])) {
            ResponseService::error('Email already registered', 409);
        }

        // Create user
        $userId = $this->userModel->createUser([
            'fullname' => $data['fullname'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'subscriber'
        ]);

        ResponseService::success('Account created successfully', [
            'user_id' => $userId,
            'message' => 'Please login to continue'
        ], 201);
    }

    public function login(): void
    {
        $data = Request::body();

        // Validate input
        $validator = new Validator($data);
        $validator->required('email')->email('email')
                  ->required('password');

        if (!$validator->validate()) {
            ResponseService::error('Validation failed', 422, $validator->errors());
        }

        // Find user
        $user = $this->userModel->findByEmail($data['email']);

        if (!$user || !password_verify($data['password'], $user['password'])) {
            ResponseService::error('Invalid email or password', 401);
        }

        if (!$user['is_active']) {
            ResponseService::error('Account is deactivated', 403);
        }

        // Generate token
        $token = JwtService::generateToken($user);

        // Remove password from response
        unset($user['password']);

        ResponseService::success('Login successful', [
            'token' => $token,
            'user' => $user
        ]);
    }

    public function me(): void
    {
        $user = \App\Middleware\AuthMiddleware::handle();
        
        $userData = $this->userModel->find($user->id);
        unset($userData['password']);

        ResponseService::success('User profile', $userData);
    }

    public function updateProfile(): void
    {
        $authUser = \App\Middleware\AuthMiddleware::handle();
        $data = Request::body();

        $updateData = [];
        if (isset($data['fullname'])) $updateData['fullname'] = $data['fullname'];
        if (isset($data['bio'])) $updateData['bio'] = $data['bio'];

        if (!empty($updateData)) {
            $this->userModel->updateProfile($authUser->id, $updateData);
        }

        ResponseService::success('Profile updated successfully');
    }
}