<?php
/**
 * Application Constants
 */

// Application
define('APP_NAME', 'AK Gym Management System');
define('APP_VERSION', '1.0.0');
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('APP_DEBUG', APP_ENV === 'development');

// File paths
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('SRC_PATH', ROOT_PATH . '/src');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('DATABASE_PATH', ROOT_PATH . '/database');

// URLs
define('APP_URL', 'http://localhost/ak-gym-management');
define('ASSETS_URL', APP_URL . '/css');
define('JS_URL', APP_URL . '/js');
define('IMG_URL', APP_URL . '/images');

// Session
define('SESSION_TIMEOUT', 3600); // 1 hour
define('SESSION_COOKIE_NAME', 'ak_gym_session');

// User roles
define('ROLE_ADMIN', 'admin');
define('ROLE_TRAINER', 'trainer');
define('ROLE_MEMBER', 'member');

// Membership status
define('STATUS_ACTIVE', 'active');
define('STATUS_INACTIVE', 'inactive');
define('STATUS_EXPIRED', 'expired');
define('STATUS_SUSPENDED', 'suspended');

// Attendance
define('ATTENDANCE_CHECKIN', 'check_in');
define('ATTENDANCE_CHECKOUT', 'check_out');

// Payment status
define('PAYMENT_PENDING', 'pending');
define('PAYMENT_COMPLETED', 'completed');
define('PAYMENT_FAILED', 'failed');
define('PAYMENT_REFUNDED', 'refunded');

// Email
define('MAIL_FROM', 'noreply@akgym.com');
define('MAIL_FROM_NAME', 'AK Gym Management');
define('MAIL_HOST', getenv('MAIL_HOST') ?: 'smtp.gmail.com');
define('MAIL_PORT', getenv('MAIL_PORT') ?: 587);
define('MAIL_USERNAME', getenv('MAIL_USERNAME') ?: '');
define('MAIL_PASSWORD', getenv('MAIL_PASSWORD') ?: '');

?>
