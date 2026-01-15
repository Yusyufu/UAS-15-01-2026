<?php
/**
 * Header Partial
 */
?>
<header class="main-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0"><?= e($title ?? 'Dashboard') ?></h4>
            <small><?= tanggal(date('Y-m-d'), 'l, d F Y') ?></small>
        </div>
        <div class="dropdown">
            <button class="btn btn-ghost dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle"></i> <?= e(APP_AUTHOR) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Pengaturan</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</header>
