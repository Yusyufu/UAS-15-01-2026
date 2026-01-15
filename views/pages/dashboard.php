<?php
/**
 * Dashboard Page
 */
$recentOrders = recent_orders($orders, 5);
$topProducts = top_products($orders, 5);
?>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Produk</div>
                    <div class="stat-value"><?= $stats['total_products'] ?></div>
                </div>
                <i class="bi bi-box-seam stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Orders (Paid)</div>
                    <div class="stat-value"><?= $stats['orders'] ?></div>
                </div>
                <i class="bi bi-receipt stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Revenue</div>
                    <div class="stat-value"><?= rupiah($stats['revenue']) ?></div>
                </div>
                <i class="bi bi-wallet2 stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Avg Order Value</div>
                    <div class="stat-value"><?= rupiah($stats['aov']) ?></div>
                </div>
                <i class="bi bi-graph-up stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-label">Pending</div>
                <div class="stat-value"><?= $stats['pending_orders'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-label">New Customers</div>
                <div class="stat-value"><?= $stats['new_customers'] ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Transaksi Terbaru</h5>
                <a href="<?= url('?page=transactions') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Customer</th>
                            <th>Channel</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $o): ?>
                        <tr>
                            <td><code>#<?= $o['id'] ?></code></td>
                            <td><?= $o['date']->format('d M Y H:i') ?></td>
                            <td><?= e($o['customer']) ?></td>
                            <td><span class="badge badge-channel"><?= e($o['channel']) ?></span></td>
                            <td><?= rupiah($o['total']) ?></td>
                            <td>
                                <?php $statusClass = 'badge-status-' . strtolower($o['status']); ?>
                                <span class="badge <?= $statusClass ?>"><?= $o['status'] ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Produk Terlaris</h5>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($topProducts['labels'] as $i => $name): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span><?= e($name) ?></span>
                    <span class="text-muted"><?= rupiah($topProducts['values'][$i]) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
