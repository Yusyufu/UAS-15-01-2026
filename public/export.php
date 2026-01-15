<?php
/**
 * Export CSV Handler
 * Author: Muhammad Yusuf Abdul Kamal
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../app/Helpers/functions.php';
require_once __DIR__ . '/../data/dummy.php';

$type = $_GET['type'] ?? 'products';

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $type . '_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');

// Add BOM for Excel compatibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

switch ($type) {
    case 'products':
        fputcsv($output, ['ID', 'SKU', 'Nama Produk']);
        foreach ($products as $product) {
            fputcsv($output, [
                $product['id'],
                $product['sku'],
                $product['name'],
            ]);
        }
        break;
        
    case 'transactions':
        fputcsv($output, ['ID', 'Tanggal', 'Customer', 'Channel', 'Total', 'Status', 'New Customer']);
        foreach ($orders as $o) {
            fputcsv($output, [
                $o['id'],
                $o['date']->format('Y-m-d H:i:s'),
                $o['customer'],
                $o['channel'],
                $o['total'],
                $o['status'],
                $o['is_new_customer'] ? 'Yes' : 'No',
            ]);
        }
        break;
}

fclose($output);
exit;
