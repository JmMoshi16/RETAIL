<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Breadcrumb back link -->
<a href="<?= base_url('products') ?>" class="back-link">
    <i class="bi bi-arrow-left"></i>
    <span>Back to Products</span>
</a>

<!-- Page header -->
<div class="page-header" style="margin-bottom:1.75rem;">
    <div>
        <h1 class="page-title">Add New Product</h1>
        <p class="page-subtitle">Fill in the details below to add a new product to your inventory</p>
    </div>
</div>

<!-- Error display -->
<?php if (isset($errors) && !empty($errors)): ?>
<div class="pg-alert pg-alert-error" style="margin-bottom:1.25rem;">
    <i class="bi bi-exclamation-circle-fill"></i>
    <div>
        <?php foreach ($errors as $e): ?>
        <div><?= esc($e) ?></div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Two-column form layout -->
<div class="pf-form-layout">

    <!-- LEFT: Main form card -->
    <div class="pf-form-main">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Product Information</span>
                <span style="font-size:0.72rem;color:var(--text-muted);">* Required fields</span>
            </div>
            <div style="padding:1.5rem;">
                <form action="<?= base_url('products/store') ?>" method="POST" enctype="multipart/form-data" id="createProductForm">
                    <?= csrf_field() ?>

                    <!-- Row 1: Name + SKU -->
                    <div class="pf-row">
                        <div class="pf-col-8">
                            <div class="form-group">
                                <label class="form-label">Product Name <span class="pf-required">*</span></label>
                                <input type="text" name="product_name" class="form-input" placeholder="e.g. Classic White T-Shirt" value="<?= old('product_name') ?>" required>
                            </div>
                        </div>
                        <div class="pf-col-4">
                            <div class="form-group">
                                <label class="form-label">SKU <span class="pf-required">*</span></label>
                                <input type="text" name="sku" class="form-input" placeholder="CWT-001" value="<?= old('sku') ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Category + Brand -->
                    <div class="pf-row">
                        <div class="pf-col-6">
                            <div class="form-group">
                                <label class="form-label">Category <span class="pf-required">*</span></label>
                                <input type="text" name="category" class="form-input" placeholder="T-Shirts, Pants, Jackets..." value="<?= old('category') ?>" required>
                            </div>
                        </div>
                        <div class="pf-col-6">
                            <div class="form-group">
                                <label class="form-label">Brand</label>
                                <input type="text" name="brand" class="form-input" placeholder="e.g. ThreadHub" value="<?= old('brand') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Price + Image -->
                    <div class="pf-row">
                        <div class="pf-col-6">
                            <div class="form-group">
                                <label class="form-label">Base Price (₱) <span class="pf-required">*</span></label>
                                <div class="pf-input-prefix">
                                    <span class="pf-prefix-symbol">₱</span>
                                    <input type="number" name="base_price" class="form-input pf-has-prefix" placeholder="0.00" step="0.01" min="0" value="<?= old('base_price') ?>" required>
                                </div>
                                <span class="form-hint">Default price before variant overrides</span>
                            </div>
                        </div>
                        <div class="pf-col-6">
                            <div class="form-group">
                                <label class="form-label">Product Image</label>
                                <div class="pf-upload-zone" id="uploadZone" onclick="document.getElementById('imageInput').click()">
                                    <div class="pf-upload-inner" id="uploadInner">
                                        <i class="bi bi-cloud-arrow-up pf-upload-icon"></i>
                                        <span class="pf-upload-text">Click to upload</span>
                                        <span class="pf-upload-hint">JPG, PNG, WEBP — max 2MB</span>
                                    </div>
                                    <img id="imagePreview" class="pf-upload-preview" style="display:none;" alt="Preview">
                                </div>
                                <input type="file" id="imageInput" name="image" accept="image/*" style="display:none;" onchange="previewImage(this)">
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-input form-textarea" rows="4" placeholder="Add a product description (optional)..."><?= old('description') ?></textarea>
                    </div>

                    <!-- Actions -->
                    <div class="pf-form-actions">
                        <button type="submit" class="btn-create-order" style="gap:0.5rem;">
                            <i class="bi bi-check-lg"></i> Save Product
                        </button>
                        <a href="<?= base_url('products') ?>" class="btn btn-ghost">Cancel</a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- RIGHT: Tips + quick info -->
    <div class="pf-form-side">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Quick Tips</span>
                <i class="bi bi-lightbulb" style="color:var(--accent-orange);"></i>
            </div>
            <div style="padding:1.25rem;">
                <ul class="pf-tips-list">
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> SKU must be unique across all products</li>
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Add size/color variants after saving</li>
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Base price is the fallback; variants can override it</li>
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> High-quality square images look best in the grid</li>
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Use clear, descriptive names for better searchability</li>
                </ul>
            </div>
        </div>

        <!-- Status card -->
        <div class="card" style="margin-top:1rem;">
            <div class="card-header">
                <span class="card-title">Product Status</span>
            </div>
            <div style="padding:1.25rem;">
                <div class="pf-status-toggle">
                    <div>
                        <div style="font-size:0.85rem;font-weight:600;color:var(--text-heading);">Active by default</div>
                        <div style="font-size:0.75rem;color:var(--text-muted);margin-top:0.2rem;">New products are set to Active</div>
                    </div>
                    <div class="pf-toggle-pill active" id="statusPill">
                        <div class="pf-toggle-knob"></div>
                    </div>
                </div>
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

/* Drag & drop */
const zone = document.getElementById('uploadZone');
zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('pf-drag-over'); });
zone.addEventListener('dragleave', () => zone.classList.remove('pf-drag-over'));
zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.classList.remove('pf-drag-over');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('imageInput').files = dt.files;
        previewImage(document.getElementById('imageInput'));
    }
});
</script>
<?= $this->endSection() ?>
