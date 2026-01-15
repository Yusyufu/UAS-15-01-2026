<?php
/**
 * Sidebar Partial
 */
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <span><i class="bi bi-shop"></i> <?= e(APP_NAME) ?></span>
    </div>
    
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= isActive('dashboard') ?>" href="<?= url('?page=dashboard') ?>">
                    <i class="bi bi-layout-text-window"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= isActive('products') ?>" href="<?= url('?page=products') ?>">
                    <i class="bi bi-box"></i> Produk
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= isActive('transactions') ?>" href="<?= url('?page=transactions') ?>">
                    <i class="bi bi-receipt"></i> Transaksi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= isActive('reports') ?>" href="<?= url('?page=reports') ?>">
                    <i class="bi bi-bar-chart"></i> Laporan
                </a>
            </li>
        </ul>
        
        <hr>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="<?= url('export.php') ?>">
                    <i class="bi bi-download"></i> Export CSV
                </a>
            </li>
        </ul>
    </nav>
</aside>
