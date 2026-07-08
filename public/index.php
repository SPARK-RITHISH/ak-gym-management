<?php
/**
 * AK Gym Management System
 * Main Entry Point
 */

session_start();

require_once '../config/constants.php';
require_once '../config/database.php';

// Simple routing
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request_method = $_SERVER['REQUEST_METHOD'];

// Remove base path
$base_path = '/ak-gym-management';
$route = str_replace($base_path, '', $request_uri);
if ($route === '') $route = '/';

// Basic routing
switch ($route) {
    case '/':
        include 'views/home.php';
        break;
    case '/login':
        include 'views/login.php';
        break;
    case '/dashboard':
        include 'views/dashboard.php';
        break;
    case '/members':
        include 'views/members.php';
        break;
    case '/attendance':
        include 'views/attendance.php';
        break;
    case '/payments':
        include 'views/payments.php';
        break;
    case '/profile':
        include 'views/profile.php';
        break;
    default:
        http_response_code(404);
        include 'views/404.php';
        break;
}

?>
