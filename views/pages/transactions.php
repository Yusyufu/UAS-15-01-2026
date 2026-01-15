<?php
/**
 * Transactions Page
 */
$statusFilter = $_GET['status'] ?? '';
$filteredOrders = $statusFilter 
    ? array_filter($orders, fn($o) => $o['status'] === $statusFilter)
    : $orders;
$filteredOrders = recent_orders($filteredOrders, 50);
?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Transaksi</h5>
        <div class="d-flex gap-2">
            <select class="form-select form-select-sm" style="width: auto;" onchange="filterStatus(this.value)">
                <option value="">Semua Status</option>
                <option value="PAID" <?= $statusFilter === 'PAID' ? 'selected' : '' ?>>Paid</option>
                <option value="PENDING" <?= $statusFilter === 'PENDING' ? 'selected' : '' ?>>Pending</option>
                <option value="CANCELLED" <?= $statusFilter === 'CANCELLED' ? 'selected' : '' ?>>Cancelled</option>
            </select>
            <a href="<?= url('export.php?type=transactions') ?>" class="btn btn-sm btn-primary">
                <i class="bi bi-download"></i> Export
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Channel</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($filteredOrders as $o): ?>
                <tr>
                    <td><code>#<?= $o['id'] ?></code></td>
                    <td><?= $o['date']->format('d M Y H:i') ?></td>
                    <td>
                        <?= e($o['customer']) ?>
                        <?php if ($o['is_new_customer']): ?>
                            <span class="badge badge-new">New</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge badge-channel"><?= e($o['channel']) ?></span></td>
                    <td><?= count($o['items']) ?></td>
                    <td><?= rupiah($o['total']) ?></td>
                    <td>
                        <?php $statusClass = 'badge-status-' . strtolower($o['status']); ?>
                        <span class="badge <?= $statusClass ?>"><?= $o['status'] ?></span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-ghost"><i class="bi bi-eye"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterStatus(status) {
    const url = new URL(window.location);
    if (status) {
        url.searchParams.set('status', status);
    } else {
        url.searchParams.delete('status');
    }
    url.searchParams.set('page', 'transactions');
    window.location = url;
}
</script>
