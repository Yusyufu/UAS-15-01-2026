<?php
/**
 * Products Page
 */
$topProducts = top_products($orders, count($products));
?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Produk</h5>
        <a href="<?= url('export.php?type=products') ?>" class="btn btn-sm btn-primary">
            <i class="bi bi-download"></i> Export
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Total Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <?php 
                    $idx = array_search($product['name'], $topProducts['labels']);
                    $revenue = $idx !== false ? $topProducts['values'][$idx] : 0;
                ?>
                <tr>
                    <td><?= $product['id'] ?></td>
                    <td><code><?= e($product['sku']) ?></code></td>
                    <td><?= e($product['name']) ?></td>
                    <td class="text-muted"><?= rupiah($revenue) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
