<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<a href="<?= base_url('products') ?>" class="back-link">
    <i class="bi bi-arrow-left"></i>
    <span>Back to Products</span>
</a>

<div class="page-header" style="margin-bottom:1.75rem;">
    <div>
        <h1 class="page-title">Edit: <?= esc($product['product_name']) ?></h1>
        <p class="page-subtitle">Update product details and manage size/color variants</p>
    </div>
    <a href="<?= base_url('products/show/' . $product['id']) ?>" class="btn btn-ghost">
        <i class="bi bi-eye"></i> View
    </a>
</div>

<!-- Two-column layout -->
<div class="pf-form-layout">

    <!-- LEFT: Main product form -->
    <div class="pf-form-main">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Product Details</span>
                <span class="badge badge-<?= $product['is_active'] ? 'success' : 'danger' ?>">
                    <?= $product['is_active'] ? 'Active' : 'Inactive' ?>
                </span>
            </div>
            <div style="padding:1.5rem;">
                <form action="<?= base_url('products/update/' . $product['id']) ?>" method="POST" enctype="multipart/form-data" id="editProductForm">
                    <?= csrf_field() ?>

                    <div class="pf-row">
                        <div class="pf-col-8">
                            <div class="form-group">
                                <label class="form-label">Product Name <span class="pf-required">*</span></label>
                                <input type="text" name="product_name" class="form-input" value="<?= esc($product['product_name']) ?>" required>
                            </div>
                        </div>
                        <div class="pf-col-4">
                            <div class="form-group">
                                <label class="form-label">SKU <span class="pf-required">*</span></label>
                                <input type="text" name="sku" class="form-input" value="<?= esc($product['sku']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="pf-row">
                        <div class="pf-col-6">
                            <div class="form-group">
                                <label class="form-label">Category <span class="pf-required">*</span></label>
                                <input type="text" name="category" class="form-input" value="<?= esc($product['category']) ?>" required>
                            </div>
                        </div>
                        <div class="pf-col-6">
                            <div class="form-group">
                                <label class="form-label">Brand</label>
                                <input type="text" name="brand" class="form-input" value="<?= esc($product['brand'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="pf-row">
                        <div class="pf-col-6">
                            <div class="form-group">
                                <label class="form-label">Base Price (₱) <span class="pf-required">*</span></label>
                                <div class="pf-input-prefix">
                                    <span class="pf-prefix-symbol">₱</span>
                                    <input type="number" name="base_price" class="form-input pf-has-prefix" step="0.01" min="0" value="<?= $product['base_price'] ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="pf-col-6">
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="is_active" class="form-input form-select">
                                    <option value="1" <?= $product['is_active'] ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= !$product['is_active'] ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Image upload -->
                    <div class="form-group">
                        <label class="form-label">Product Image</label>
                        <div class="pf-upload-zone <?= $product['image'] ? 'has-image' : '' ?>" id="uploadZone" onclick="document.getElementById('imageInput').click()">
                            <div class="pf-upload-inner" id="uploadInner" style="<?= $product['image'] ? 'display:none;' : '' ?>">
                                <i class="bi bi-cloud-arrow-up pf-upload-icon"></i>
                                <span class="pf-upload-text">Click to replace image</span>
                                <span class="pf-upload-hint">JPG, PNG, WEBP — max 2MB</span>
                            </div>
                            <?php if ($product['image']): ?>
                            <img id="imagePreview" class="pf-upload-preview" src="<?= base_url('uploads/products/' . rawurlencode($product['image'])) ?>" alt="Current image">
                            <?php else: ?>
                            <img id="imagePreview" class="pf-upload-preview" style="display:none;" alt="Preview">
                            <?php endif; ?>
                        </div>
                        <input type="file" id="imageInput" name="image" accept="image/*" style="display:none;" onchange="previewImage(this)">
                        <?php if ($product['image']): ?>
                        <span class="form-hint" style="margin-top:0.4rem;">Click the image above to upload a new one</span>
                        <?php endif; ?>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-input form-textarea" rows="3"><?= esc($product['description'] ?? '') ?></textarea>
                    </div>

                    <div class="pf-form-actions">
                        <button type="submit" class="btn-create-order" style="gap:0.5rem;">
                            <i class="bi bi-check-lg"></i> Update Product
                        </button>
                        <a href="<?= base_url('products') ?>" class="btn btn-ghost">Cancel</a>
                        <!-- Danger delete -->
                        <form action="<?= base_url('products/delete/' . $product['id']) ?>" method="POST" onsubmit="return confirm('Delete this product permanently?')" style="margin-left:auto;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn" style="background:#fef2f2;color:var(--danger);border:1px solid #fecaca;">
                                <i class="bi bi-trash3"></i> Delete
                            </button>
                        </form>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- RIGHT: Variants panel -->
    <div class="pf-form-side">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Variants</span>
                <span class="badge badge-neutral"><?= count($product['variants'] ?? []) ?> variant<?= count($product['variants'] ?? []) !== 1 ? 's' : '' ?></span>
            </div>

            <!-- Existing variants list -->
            <?php if (!empty($product['variants'])): ?>
            <div style="padding:0.75rem 1.25rem;">
                <?php foreach ($product['variants'] as $v): ?>
                <div class="pv-variant-row">
                    <div class="pv-variant-info">
                        <div class="pv-variant-swatch" style="background:<?= in_array(strtolower($v['color']), ['black','white','red','blue','green','navy','grey','gray','brown','pink','yellow','orange','purple']) ? strtolower($v['color']) : '#' . substr(md5($v['color']),0,6) ?>;"></div>
                        <div>
                            <div class="pv-variant-label"><?= esc($v['size']) ?> / <?= esc($v['color']) ?></div>
                            <div class="pv-variant-sub">Stock: <?= $v['stock'] ?> &nbsp;·&nbsp; ₱<?= number_format($v['price'], 2) ?></div>
                        </div>
                    </div>
                    <form action="<?= base_url('products/variants/delete/' . $v['id']) ?>" method="POST" onsubmit="return confirm('Remove this variant?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="pv-delete-btn" title="Remove variant">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div style="padding:2.5rem;text-align:center;">
                <i class="bi bi-grid-3x3" style="font-size:1.75rem;color:#ccc;display:block;margin-bottom:0.5rem;"></i>
                <p style="font-size:0.82rem;color:var(--text-muted);margin:0;">No variants yet. Add one below.</p>
            </div>
            <?php endif; ?>

            <!-- Add variant form -->
            <div style="padding:1.1rem 1.25rem;border-top:1px solid var(--border);background:var(--bg-surface);">
                <div style="font-size:0.78rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);margin-bottom:0.85rem;">Add Variant</div>
                <form action="<?= base_url('products/' . $product['id'] . '/variants/store') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="pf-row" style="gap:0.6rem;">
                        <div class="pf-col-6">
                            <input type="text" name="size" class="form-input" placeholder="Size (e.g. M)" required style="font-size:0.8rem;padding:0.5rem 0.75rem;">
                        </div>
                        <div class="pf-col-6">
                            <input type="text" name="color" class="form-input" placeholder="Color (e.g. Black)" required style="font-size:0.8rem;padding:0.5rem 0.75rem;">
                        </div>
                        <div class="pf-col-6" style="margin-top:0.5rem;">
                            <input type="number" name="stock" class="form-input" placeholder="Qty" min="0" required style="font-size:0.8rem;padding:0.5rem 0.75rem;">
                        </div>
                        <div class="pf-col-6" style="margin-top:0.5rem;">
                            <input type="number" name="price" class="form-input" placeholder="Price ₱" step="0.01" min="0" value="<?= $product['base_price'] ?>" required style="font-size:0.8rem;padding:0.5rem 0.75rem;">
                        </div>
                    </div>
                    <button type="submit" class="btn-create-order" style="width:100%;justify-content:center;margin-top:0.85rem;font-size:0.8rem;padding:0.55rem;">
                        <i class="bi bi-plus"></i> Add Variant
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('imagePreview');
            const inner   = document.getElementById('uploadInner');
            preview.src = e.target.result;
            preview.style.display = 'block';
            inner.style.display   = 'none';
            document.getElementById('uploadZone').classList.add('has-image');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
const zone = document.getElementById('uploadZone');
zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('pf-drag-over'); });
zone.addEventListener('dragleave', () => zone.classList.remove('pf-drag-over'));
zone.addEventListener('drop', e => {
    e.preventDefault(); zone.classList.remove('pf-drag-over');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const dt = new DataTransfer(); dt.items.add(file);
        document.getElementById('imageInput').files = dt.files;
        previewImage(document.getElementById('imageInput'));
    }
});
</script>
<?= $this->endSection() ?>
