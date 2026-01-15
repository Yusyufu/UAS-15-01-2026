<?php
/**
 * Reports Page
 */
$kpi = compute_kpi($orders);
$paidCount = count(array_filter($orders, fn($o) => $o['status'] === 'PAID'));
$pendingCount = count(array_filter($orders, fn($o) => $o['status'] === 'PENDING'));
$cancelledCount = count(array_filter($orders, fn($o) => $o['status'] === 'CANCELLED'));
$topProducts = top_products($orders, 7);
?>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Ringkasan Penjualan</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Total Revenue</span>
                    <strong><?= rupiah($kpi['revenue']) ?></strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Total Orders (Paid)</span>
                    <strong><?= $kpi['orders'] ?></strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Average Order Value</span>
                    <strong><?= rupiah($kpi['aov']) ?></strong>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted">New Customers</span>
                    <strong><?= $kpi['new_customers'] ?></strong>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Status Transaksi</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Paid</span>
                    <span class="badge badge-status-paid"><?= $paidCount ?></span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Pending</span>
                    <span class="badge badge-status-pending"><?= $pendingCount ?></span>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted">Cancelled</span>
                    <span class="badge badge-status-cancelled"><?= $cancelledCount ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Top Products by Revenue</h5>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($topProducts['labels'] as $i => $name): ?>
                <li class="list-group-item d-flex justify-content-between">
                    <span><?= ($i + 1) ?>. <?= e($name) ?></span>
                    <span class="text-muted"><?= rupiah($topProducts['values'][$i]) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Export Laporan</h5>
            </div>
            <div class="card-body d-grid gap-2">
                <a href="<?= url('export.php?type=products') ?>" class="btn btn-outline-primary">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Export Produk (CSV)
                </a>
                <a href="<?= url('export.php?type=transactions') ?>" class="btn btn-outline-primary">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Export Transaksi (CSV)
                </a>
            </div>
        </div>
    </div>
</div>
