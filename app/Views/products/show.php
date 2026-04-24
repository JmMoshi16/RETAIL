<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<a href="<?= base_url('products') ?>" class="back-link">
    <i class="bi bi-arrow-left"></i>
    <span>Back to Products</span>
</a>

<!-- Page header -->
<div class="page-header" style="margin-bottom:1.75rem;">
    <div>
        <h1 class="page-title"><?= esc($product['product_name']) ?></h1>
        <p class="page-subtitle">
            <span class="badge badge-neutral" style="font-size:0.72rem;"><?= esc(ucfirst($product['category'])) ?></span>
            <?php if ($product['brand']): ?>
            &nbsp;·&nbsp; <?= esc($product['brand']) ?>
            <?php endif; ?>
        </p>
    </div>
    <div style="display:flex;gap:0.6rem;">
        <a href="<?= base_url('products/edit/' . $product['id']) ?>" class="btn-create-order" style="gap:0.5rem;">
            <i class="bi bi-pencil"></i> Edit Product
        </a>
        <form action="<?= base_url('products/delete/' . $product['id']) ?>" method="POST" onsubmit="return confirm('Delete this product permanently?')">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-ghost" style="color:var(--danger);border-color:#fecaca;">
                <i class="bi bi-trash3"></i>
            </button>
        </form>
    </div>
</div>

<!-- Two-col layout -->
<div class="pf-form-layout">

    <!-- LEFT: Image + basic info -->
    <div style="flex:0 0 340px;min-width:0;">
        <div class="card">
            <!-- Product image -->
            <?php if ($product['image']): ?>
                <img src="<?= base_url('uploads/products/' . rawurlencode($product['image'])) ?>"
                     style="width:100%;aspect-ratio:1/1;object-fit:cover;display:block;border-radius:16px 16px 0 0;"
                     alt="<?= esc($product['product_name']) ?>">
            <?php else: ?>
                <div style="width:100%;aspect-ratio:1/1;background:var(--bg-surface);display:flex;align-items:center;justify-content:center;border-radius:16px 16px 0 0;flex-direction:column;gap:0.5rem;">
                    <i class="bi bi-image" style="font-size:3rem;color:#ccc;"></i>
                    <span style="font-size:0.75rem;color:var(--text-muted);">No image uploaded</span>
                </div>
            <?php endif; ?>

            <!-- Info body -->
            <div style="padding:1.35rem;">
                <!-- Price + status row -->
                <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:1.25rem;">
                    <div>
                        <div style="font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);margin-bottom:0.2rem;">Base Price</div>
                        <div style="font-size:2rem;font-weight:800;color:var(--text-heading);letter-spacing:-0.03em;line-height:1;">
                            ₱<?= number_format($product['base_price'], 2) ?>
                        </div>
                    </div>
                    <span class="badge badge-<?= $product['is_active'] ? 'success' : 'danger' ?>" style="font-size:0.78rem;padding:0.3rem 0.8rem;">
                        <?= $product['is_active'] ? 'Active' : 'Inactive' ?>
                    </span>
                </div>

                <!-- Meta grid -->
                <div class="pshow-meta-grid">
                    <div class="pshow-meta-item">
                        <div class="pshow-meta-label">SKU</div>
                        <div class="pshow-meta-value"><?= esc($product['sku']) ?></div>
                    </div>
                    <div class="pshow-meta-item">
                        <div class="pshow-meta-label">Brand</div>
                        <div class="pshow-meta-value"><?= esc($product['brand'] ?? '—') ?></div>
                    </div>
                    <div class="pshow-meta-item">
                        <div class="pshow-meta-label">Category</div>
                        <div class="pshow-meta-value"><?= esc(ucfirst($product['category'])) ?></div>
                    </div>
                    <div class="pshow-meta-item">
                        <div class="pshow-meta-label">Variants</div>
                        <div class="pshow-meta-value"><?= count($product['variants'] ?? []) ?></div>
                    </div>
                </div>

                <?php if ($product['description']): ?>
                <div style="margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid var(--border);">
                    <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);margin-bottom:0.5rem;">Description</div>
                    <p style="font-size:0.85rem;color:var(--text-body);line-height:1.75;margin:0;"><?= nl2br(esc($product['description'])) ?></p>
                </div>
                <?php endif; ?>

                <!-- CTA -->
                <div style="margin-top:1.5rem;display:flex;flex-direction:column;gap:0.6rem;">
                    <a href="<?= base_url('products/edit/' . $product['id']) ?>" class="btn-create-order" style="justify-content:center;gap:0.5rem;">
                        <i class="bi bi-pencil-square"></i> Edit Product
                    </a>
                    <a href="<?= base_url('sales/create') ?>" class="btn btn-ghost" style="justify-content:center;">
                        <i class="bi bi-receipt"></i> Record Sale
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT: Variants table -->
    <div style="flex:1;min-width:0;">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Product Variants</span>
                <div style="display:flex;align-items:center;gap:0.75rem;">
                    <span style="font-size:0.78rem;color:var(--text-muted);">
                        <?= count($product['variants'] ?? []) ?> variant<?= count($product['variants'] ?? []) !== 1 ? 's' : '' ?>
                    </span>
                    <a href="<?= base_url('products/edit/' . $product['id']) ?>" class="btn btn-ghost btn-sm">
                        <i class="bi bi-plus"></i> Add Variant
                    </a>
                </div>
            </div>

            <?php if (empty($product['variants'])): ?>
            <div style="padding:4rem;text-align:center;">
                <i class="bi bi-grid-3x3" style="font-size:2rem;color:#ccc;display:block;margin-bottom:0.75rem;"></i>
                <p style="font-size:0.85rem;color:var(--text-muted);margin:0 0 1rem;">No variants added yet.</p>
                <a href="<?= base_url('products/edit/' . $product['id']) ?>" class="btn-create-order" style="font-size:0.8rem;">
                    <i class="bi bi-plus"></i> Add First Variant
                </a>
            </div>
            <?php else: ?>
            <div class="table-wrapper">
                <table class="smro-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Size</th>
                            <th>Color</th>
                            <th>Stock</th>
                            <th>Price</th>
                            <th>vs. Base</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($product['variants'] as $i => $v):
                            $diff = $v['price'] - $product['base_price'];
                            $colorHex = in_array(strtolower($v['color']), ['black','white','red','blue','green','navy','grey','gray','brown','pink','yellow','orange','purple'])
                                ? strtolower($v['color'])
                                : '#' . substr(md5($v['color']), 0, 6);
                        ?>
                        <tr>
                            <td style="font-family:monospace;font-size:0.75rem;color:var(--text-muted);"><?= sprintf('%02d', $i + 1) ?></td>
                            <td>
                                <span class="badge badge-neutral" style="font-size:0.78rem;font-weight:700;padding:0.25rem 0.65rem;">
                                    <?= esc($v['size']) ?>
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:0.6rem;">
                                    <div style="width:18px;height:18px;border-radius:4px;background:<?= $colorHex ?>;border:1px solid var(--border);flex-shrink:0;"></div>
                                    <span style="font-size:0.83rem;"><?= esc($v['color']) ?></span>
                                </div>
                            </td>
                            <td>
                                <?php if ($v['stock'] < 5): ?>
                                    <span class="badge badge-danger"><i class="bi bi-exclamation-triangle" style="font-size:0.65rem;"></i> <?= $v['stock'] ?> Low</span>
                                <?php elseif ($v['stock'] < 20): ?>
                                    <span class="badge badge-warning"><?= $v['stock'] ?></span>
                                <?php else: ?>
                                    <span class="badge badge-success"><i class="bi bi-check" style="font-size:0.7rem;"></i> <?= $v['stock'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td style="font-weight:700;color:var(--text-heading);">₱<?= number_format($v['price'], 2) ?></td>
                            <td>
                                <?php if ($diff > 0): ?>
                                    <span style="font-size:0.75rem;color:var(--danger);font-weight:600;">+₱<?= number_format($diff, 2) ?></span>
                                <?php elseif ($diff < 0): ?>
                                    <span style="font-size:0.75rem;color:var(--success);font-weight:600;">-₱<?= number_format(abs($diff), 2) ?></span>
                                <?php else: ?>
                                    <span style="font-size:0.75rem;color:var(--text-muted);">Base</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Stock summary footer -->
            <?php
            $totalStock = array_sum(array_column($product['variants'], 'stock'));
            $lowCount   = count(array_filter($product['variants'], fn($v) => $v['stock'] < 5));
            ?>
            <div style="padding:0.85rem 1.25rem;background:var(--bg-surface);border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
                <span style="font-size:0.8rem;color:var(--text-muted);">
                    Total stock: <strong style="color:var(--text-heading);"><?= number_format($totalStock) ?> units</strong>
                </span>
                <?php if ($lowCount > 0): ?>
                <span class="badge badge-danger">
                    <i class="bi bi-exclamation-triangle" style="font-size:0.65rem;"></i>
                    <?= $lowCount ?> low stock
                </span>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
