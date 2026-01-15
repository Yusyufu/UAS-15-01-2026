<?php
/**
 * Helper Functions
 */

/**
 * Load view file
 */
function view(string $name, array $data = []): void
{
    extract($data);
    $file = VIEW_PATH . '/' . str_replace('.', '/', $name) . '.php';
    
    if (file_exists($file)) {
        require $file;
    } else {
        throw new Exception("View not found: {$name}");
    }
}

/**
 * Generate URL
 */
function url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

/**
 * Format currency (Rupiah)
 */
function rupiah(int|float $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Format date Indonesia
 */
function tanggal(string $date, string $format = 'd M Y'): string
{
    return date($format, strtotime($date));
}

/**
 * Escape HTML output
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Get current page
 */
function currentPage(): string
{
    return $_GET['page'] ?? 'dashboard';
}

/**
 * Check if current page is active
 */
function isActive(string $page): string
{
    return currentPage() === $page ? 'active' : '';
}
