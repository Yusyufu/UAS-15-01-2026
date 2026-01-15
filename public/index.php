<?php
/**
 * Entry Point - Toko Dashboard
 * Author: Muhammad Yusuf Abdul Kamal
 */

// Load configuration
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../app/Helpers/functions.php';
require_once __DIR__ . '/../data/dummy.php';

// Get current page
$page = currentPage();
$validPages = ['dashboard', 'products', 'transactions', 'reports'];

if (!in_array($page, $validPages)) {
    $page = 'dashboard';
}

// Page titles
$titles = [
    'dashboard' => 'Dashboard',
    'products' => 'Produk',
    'transactions' => 'Transaksi',
    'reports' => 'Laporan',
];

// Start output buffering for content
ob_start();
view("pages.{$page}", compact('products', 'orders', 'stats', 'startDate', 'endDate'));
$content = ob_get_clean();

// Render main layout
view('layouts.main', [
    'title' => $titles[$page],
    'content' => $content,
    'products' => $products,
    'orders' => $orders,
    'stats' => $stats,
]);
