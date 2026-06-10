<?php
/**
 * PENDULUM360 - Public Entry Point
 * All requests come through here
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Set timezone
date_default_timezone_set('Africa/Lagos');

// Load routes
require_once __DIR__ . '/../routes/api.php';