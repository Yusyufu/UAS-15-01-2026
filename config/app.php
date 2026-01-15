<?php
/**
 * Konfigurasi Aplikasi
 * Toko Dashboard - Muhammad Yusuf Abdul Kamal
 */

define('APP_NAME', 'Toko Dashboard');
define('APP_VERSION', '1.0.0');
define('APP_AUTHOR', 'Muhammad Yusuf Abdul Kamal');

// Path configuration
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('VIEW_PATH', BASE_PATH . '/views');
define('STORAGE_PATH', BASE_PATH . '/storage');

// URL configuration (sesuaikan dengan domain Anda)
define('BASE_URL', '/');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error reporting (matikan di production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
