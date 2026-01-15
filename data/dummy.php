<?php
/**
 * Data Generator - Toko Dashboard
 * Author: Muhammad Yusuf Abdul Kamal
 */

/**
 * Pick random item from array
 */
function pick(array $arr): mixed
{
    return $arr[array_rand($arr)];
}

/**
 * Generate dummy data with consistent seed
 */
function generate_data(int $days = 60, int $ordersCount = 240): array
{
    // Seed tetap -> data tidak berubah-ubah setiap refresh
    mt_srand(20260114);

    $products = [
        ['id' => 1, 'name' => 'Kopi Susu 250ml', 'sku' => 'SKU-001'],
        ['id' => 2, 'name' => 'Roti Coklat', 'sku' => 'SKU-002'],
        ['id' => 3, 'name' => 'Air Mineral', 'sku' => 'SKU-003'],
        ['id' => 4, 'name' => 'Mie Goreng', 'sku' => 'SKU-004'],
        ['id' => 5, 'name' => 'Teh Manis', 'sku' => 'SKU-005'],
        ['id' => 6, 'name' => 'Coklat Panas', 'sku' => 'SKU-006'],
        ['id' => 7, 'name' => 'Keripik', 'sku' => 'SKU-007'],
    ];

    $customers = ['Andi', 'Budi', 'Citra', 'Dewi', 'Eka', 'Fajar', 'Gina', 'Hana', 'Irfan', 'Joko'];

    $today = new DateTimeImmutable('now');
    $orders = [];

    for ($i = 0; $i < $ordersCount; $i++) {
        $daysAgo = rand_int(0, $days - 1);
        $dt = $today->sub(new DateInterval("P{$daysAgo}D"))
                    ->setTime(rand_int(8, 20), rand_int(0, 59), 0);

        // Status transaksi
        $r = mt_rand(1, 100);
        $status = ($r <= 86) ? 'PAID' : (($r <= 93) ? 'PENDING' : 'CANCELLED');

        $itemsCount = rand_int(1, 4);
        $items = [];
        $total = 0.0;

        for ($j = 0; $j < $itemsCount; $j++) {
            $p = pick($products);
            $qty = rand_int(1, 3);
            $price = (float) rand_int(6000, 32000);
            $line = $qty * $price;
            $total += $line;

            $items[] = [
                'product_id' => $p['id'],
                'product_name' => $p['name'],
                'qty' => $qty,
                'price' => $price,
                'line_total' => $line,
            ];
        }

        $orders[] = [
            'id' => 1000 + $i,
            'date' => $dt,
            'date_iso' => $dt->format('Y-m-d'),
            'customer' => pick($customers),
            'status' => $status,
            'total' => $total,
            'items' => $items,
            'is_new_customer' => (mt_rand(1, 100) <= 18),
            'channel' => pick(['Marketplace', 'Instagram', 'Website', 'WhatsApp']),
        ];
    }

    return [
        'products' => $products,
        'orders' => $orders,
    ];
}

/**
 * Random int helper
 */
function rand_int(int $min, int $max): int
{
    return mt_rand($min, $max);
}

/**
 * Filter orders by date range
 */
function filter_orders(array $orders, string $startISO, string $endISO): array
{
    $start = new DateTimeImmutable($startISO . ' 00:00:00');
    $end = new DateTimeImmutable($endISO . ' 23:59:59');

    return array_values(array_filter($orders, function ($o) use ($start, $end) {
        $d = $o['date'];
        return ($d >= $start && $d <= $end);
    }));
}

/**
 * Compute KPI from orders
 */
function compute_kpi(array $orders): array
{
    $paid = array_values(array_filter($orders, fn($o) => $o['status'] === 'PAID'));

    $revenue = array_reduce($paid, fn($s, $o) => $s + (float)$o['total'], 0.0);
    $count = count($paid);
    $aov = $count ? ($revenue / $count) : 0.0;
    $newCust = count(array_filter($paid, fn($o) => !empty($o['is_new_customer'])));

    return [
        'revenue' => $revenue,
        'orders' => $count,
        'aov' => $aov,
        'new_customers' => $newCust,
    ];
}

/**
 * Daily series for chart
 */
function daily_series(array $orders, string $startISO, string $endISO): array
{
    $start = new DateTimeImmutable($startISO);
    $end = new DateTimeImmutable($endISO);

    // Init map tanggal
    $map = [];
    for ($d = $start; $d <= $end; $d = $d->add(new DateInterval('P1D'))) {
        $map[$d->format('Y-m-d')] = 0.0;
    }

    foreach ($orders as $o) {
        if ($o['status'] !== 'PAID') continue;
        $k = $o['date_iso'];
        if (isset($map[$k])) $map[$k] += (float)$o['total'];
    }

    return [
        'labels' => array_keys($map),
        'values' => array_values($map),
    ];
}

/**
 * Top products by revenue
 */
function top_products(array $orders, int $limit = 7): array
{
    $agg = []; // name => revenue

    foreach ($orders as $o) {
        if ($o['status'] !== 'PAID') continue;
        foreach ($o['items'] as $it) {
            $name = $it['product_name'];
            $agg[$name] = ($agg[$name] ?? 0.0) + (float)$it['line_total'];
        }
    }

    arsort($agg);
    $agg = array_slice($agg, 0, $limit, true);

    return [
        'labels' => array_keys($agg),
        'values' => array_values($agg),
    ];
}

/**
 * Recent orders (sorted by date desc)
 */
function recent_orders(array $orders, int $limit = 10): array
{
    usort($orders, function ($a, $b) {
        $da = $a['date'];
        $db = $b['date'];
        return $db <=> $da; // desc
    });
    return array_slice($orders, 0, $limit);
}

// Generate data
$data = generate_data();
$products = $data['products'];
$orders = $data['orders'];

// Default date range (last 30 days)
$endDate = date('Y-m-d');
$startDate = date('Y-m-d', strtotime('-30 days'));

// Compute stats
$stats = compute_kpi($orders);
$stats['total_products'] = count($products);
$stats['pending_orders'] = count(array_filter($orders, fn($o) => $o['status'] === 'PENDING'));
