<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Welcome, <?= esc(session('user')['fullname'] ?? 'Staff') ?></h1>
        <p class="page-subtitle">Browse the current product catalog.</p>
    </div>
</div>

<?php if (empty($products)): ?>
    <div style="text-align:center;padding:80px 0;color:var(--text-muted);">
        <i class="bi bi-box-seam" style="font-size:2.5rem;display:block;margin-bottom:16px;"></i>
        <p style="font-size:.875rem;">No products available.</p>
    </div>
<?php else: ?>
<span class="section-label">All Products</span>
<div class="row g-3">
    <?php foreach ($products as $p): ?>
    <div class="col-6 col-md-4 col-xl-3">
        <div class="product-card">
            <?php if ($p['image']): ?>
                <img src="<?= base_url('uploads/products/' . esc($p['image'])) ?>" class="product-card-img" alt="">
            <?php else: ?>
                <div class="product-card-img-placeholder"><i class="bi bi-image"></i></div>
            <?php endif; ?>
            <div class="product-card-body">
                <div class="product-card-category"><?= esc($p['category']) ?></div>
                <div class="product-card-name"><?= esc($p['product_name']) ?></div>
                <div class="d-flex align-items-center justify-content-between">
                    <span class="product-card-price">₱<?= number_format($p['base_price'], 2) ?></span>
                    <span style="font-size:.7rem;color:var(--text-muted);font-family:monospace;"><?= esc($p['sku']) ?></span>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php if ($pager): ?>
<div class="pager-wrap mt-4"><?= $pager->links() ?></div>
<?php endif; ?>
<?php endif; ?>

<?= $this->endSection() ?>
