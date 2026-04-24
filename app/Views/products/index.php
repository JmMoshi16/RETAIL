<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
/* ── collect unique categories / price info for filters ── */
$allCategories = array_unique(array_column($products ?? [], 'category'));
sort($allCategories);
$prices    = array_column($products ?? [], 'base_price');
$maxPrice  = $prices ? (int) ceil(max($prices)) : 5000;
$totalCount = count($products ?? []);
?>

<!-- ================================================================
     PRODUCT GRID — Shoplytic Style
     ================================================================ -->

<!-- Page header row (breadcrumb + title + CTA) -->
<div class="pg-header">
    <div class="pg-header-left">
        <div class="pg-breadcrumb">
            <span>Products</span>
            <i class="bi bi-chevron-right"></i>
            <span class="pg-breadcrumb-active">All Products</span>
        </div>
        <div class="pg-header-meta">Showing all <strong><?= number_format($totalCount) ?></strong> item<?= $totalCount !== 1 ? 's' : '' ?> results</div>
    </div>
    <a href="<?= base_url('products/create') ?>" class="btn-create-order">
        <i class="bi bi-plus"></i> Add Product
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
<div class="pg-alert pg-alert-success">
    <i class="bi bi-check-circle-fill"></i>
    <?= session()->getFlashdata('success') ?>
</div>
<?php endif; ?>

<!-- ================================================================
     MAIN CONTENT: sidebar filters + product grid
     ================================================================ -->
<div class="pg-layout">

    <!-- ── LEFT FILTER SIDEBAR ── -->
    <aside class="pg-filters" id="pgFiltersSidebar">

        <!-- Category dropdown -->
        <div class="pf-section">
            <button class="pf-dropdown-toggle" id="catToggle" onclick="togglePFSection('catBody','catToggle')">
                <span>Categories</span>
                <i class="bi bi-chevron-down pf-toggle-icon" id="catToggleIcon"></i>
            </button>
            <div class="pf-dropdown-body" id="catBody">
                <label class="pf-radio <?= !isset($_GET['category']) ? 'checked' : '' ?>">
                    <input type="radio" name="pf_category" value="" <?= !isset($_GET['category']) ? 'checked' : '' ?> onchange="applyFilters()">
                    <span class="pf-radio-dot"></span>
                    All Categories
                </label>
                <?php foreach ($allCategories as $cat): ?>
                <label class="pf-radio <?= ($_GET['category'] ?? '') === $cat ? 'checked' : '' ?>">
                    <input type="radio" name="pf_category" value="<?= esc($cat) ?>" <?= ($_GET['category'] ?? '') === $cat ? 'checked' : '' ?> onchange="applyFilters()">
                    <span class="pf-radio-dot"></span>
                    <?= esc(ucfirst($cat)) ?>
                </label>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Price filter -->
        <div class="pf-section">
            <button class="pf-dropdown-toggle" id="priceToggle" onclick="togglePFSection('priceBody','priceToggle')">
                <span>Product Price</span>
                <i class="bi bi-chevron-down pf-toggle-icon" id="priceToggleIcon"></i>
            </button>
            <div class="pf-dropdown-body" id="priceBody">
                <?php
                $ranges = [
                    ['label' => 'All Price',          'min' => 0,    'max' => 9999999],
                    ['label' => 'Below ₱500',          'min' => 0,    'max' => 500],
                    ['label' => '₱500 – ₱1,000',       'min' => 500,  'max' => 1000],
                    ['label' => '₱1,000 – ₱2,000',     'min' => 1000, 'max' => 2000],
                    ['label' => '₱2,000 – ₱5,000',     'min' => 2000, 'max' => 5000],
                    ['label' => '₱5,000+',             'min' => 5000, 'max' => 9999999],
                ];
                foreach ($ranges as $r):
                    $active = (($_GET['pmin'] ?? '0') == $r['min'] && ($_GET['pmax'] ?? '9999999') == $r['max']);
                ?>
                <label class="pf-radio <?= $active ? 'checked' : '' ?>">
                    <input type="radio" name="pf_price" value="<?= $r['min'] ?>|<?= $r['max'] ?>" <?= $active ? 'checked' : '' ?> onchange="applyFilters()">
                    <span class="pf-radio-dot"></span>
                    <?= $r['label'] ?>
                </label>
                <?php endforeach; ?>

                <!-- Custom range slider -->
                <div class="pf-range-wrap">
                    <div class="pf-range-label">Custom Price Range :</div>
                    <div class="pf-range-bubble" id="rangeBubble">₱<span id="rangeBubbleVal"><?= $maxPrice ?></span></div>
                    <input type="range" class="pf-range-slider" id="customRange" min="0" max="<?= $maxPrice ?>" value="<?= $maxPrice ?>" oninput="updateRange(this.value)">
                    <div class="pf-range-inputs">
                        <div class="pf-range-input-box"><span>₱</span><input type="number" id="rangeMin" value="0" min="0" max="<?= $maxPrice ?>" oninput="applyCustomRange()"> </div>
                        <span class="pf-range-dash">—</span>
                        <div class="pf-range-input-box"><span>₱</span><input type="number" id="rangeMax" value="<?= $maxPrice ?>" min="0" max="<?= $maxPrice ?>" oninput="syncSlider(); applyCustomRange()"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status filter -->
        <div class="pf-section">
            <button class="pf-dropdown-toggle" id="statusToggle" onclick="togglePFSection('statusBody','statusToggle')">
                <span>Status</span>
                <i class="bi bi-chevron-down pf-toggle-icon" id="statusToggleIcon"></i>
            </button>
            <div class="pf-dropdown-body" id="statusBody">
                <label class="pf-radio <?= !isset($_GET['status']) ? 'checked' : '' ?>">
                    <input type="radio" name="pf_status" value="" <?= !isset($_GET['status']) ? 'checked' : '' ?> onchange="applyFilters()">
                    <span class="pf-radio-dot"></span> All Status
                </label>
                <label class="pf-radio <?= ($_GET['status'] ?? '') === 'active' ? 'checked' : '' ?>">
                    <input type="radio" name="pf_status" value="active" <?= ($_GET['status'] ?? '') === 'active' ? 'checked' : '' ?> onchange="applyFilters()">
                    <span class="pf-radio-dot"></span> Active
                </label>
                <label class="pf-radio <?= ($_GET['status'] ?? '') === 'inactive' ? 'checked' : '' ?>">
                    <input type="radio" name="pf_status" value="inactive" <?= ($_GET['status'] ?? '') === 'inactive' ? 'checked' : '' ?> onchange="applyFilters()">
                    <span class="pf-radio-dot"></span> Inactive
                </label>
            </div>
        </div>

        <!-- Apply button -->
        <button class="pf-apply-btn" onclick="applyFilters()">
            Apply
        </button>

    </aside>

    <!-- ── RIGHT: search bar + product grid ── -->
    <div class="pg-right">

        <!-- Toolbar: search + filter toggle -->
        <div class="pg-toolbar">
            <div class="pg-search-wrap" id="pgSearchWrap">
                <i class="bi bi-search pg-search-icon"></i>
                <input type="text" id="pgSearchInput"
                       placeholder="Search products by name or category…"
                       class="pg-search-input"
                       oninput="pgSearchHandler(this.value)"
                       autocomplete="off">
                <button class="pg-search-clear" id="pgSearchClear" onclick="clearPgSearch()" title="Clear search">
                    <i class="bi bi-x-lg"></i>
                </button>
                <span class="pg-search-kbd">/</span>
            </div>
            <button class="pg-filter-btn" id="pgFilterBtn" onclick="toggleSidebar()">
                <i class="bi bi-sliders2"></i>
                <span>Filter</span>
            </button>
        </div>

        <!-- Product grid -->
        <?php if (empty($products)): ?>
        <div class="pg-empty">
            <i class="bi bi-box-seam"></i>
            <p>No products found.</p>
            <a href="<?= base_url('products/create') ?>" class="btn-create-order" style="font-size:0.82rem;">
                <i class="bi bi-plus"></i> Add your first product
            </a>
        </div>
        <?php else: ?>

        <div class="pg-grid" id="pgGrid">
            <?php foreach ($products as $p): ?>
            <div class="pgc" data-name="<?= strtolower(esc($p['product_name'])) ?>" data-cat="<?= strtolower(esc($p['category'])) ?>" data-price="<?= $p['base_price'] ?>" data-status="<?= $p['is_active'] ? 'active' : 'inactive' ?>">

                <!-- Image -->
                <div class="pgc-img-wrap">
                    <?php if ($p['image']): ?>
                        <img src="<?= base_url('uploads/products/' . rawurlencode($p['image'])) ?>" class="pgc-img" alt="<?= esc($p['product_name']) ?>">
                    <?php else: ?>
                        <div class="pgc-img pgc-img-placeholder"><i class="bi bi-image"></i></div>
                    <?php endif; ?>

                    <!-- Hover action buttons -->
                    <div class="pgc-actions">
                        <a href="<?= base_url('products/show/' . $p['id']) ?>" class="pgc-action-btn" title="View Details">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="<?= base_url('products/edit/' . $p['id']) ?>" class="pgc-action-btn" title="Edit Product">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="<?= base_url('products/delete/' . $p['id']) ?>" method="POST" onsubmit="return confirmDelete(event,'<?= esc($p['product_name']) ?>')" style="display:contents;">
                            <?= csrf_field() ?>
                            <button type="submit" class="pgc-action-btn pgc-action-danger" title="Delete">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Status badge top-left -->
                    <div class="pgc-status-badge <?= $p['is_active'] ? 'pgc-badge-active' : 'pgc-badge-inactive' ?>">
                        <?= $p['is_active'] ? 'Active' : 'Inactive' ?>
                    </div>
                </div>

                <!-- Card body -->
                <div class="pgc-body">
                    <div class="pgc-category"><?= esc(ucfirst($p['category'])) ?></div>
                    <div class="pgc-name" title="<?= esc($p['product_name']) ?>"><?= esc($p['product_name']) ?></div>
                    <div class="pgc-footer">
                        <span class="pgc-price">₱<?= number_format($p['base_price'], 2) ?></span>
                        <div class="pgc-icon-group">
                            <a href="<?= base_url('products/show/' . $p['id']) ?>" class="pgc-icon-btn" title="View">
                                <i class="bi bi-heart"></i>
                            </a>
                            <a href="<?= base_url('products/edit/' . $p['id']) ?>" class="pgc-icon-btn" title="Edit">
                                <i class="bi bi-bag"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- No results state (hidden by default, shown by JS) -->
        <div class="pg-empty" id="pgNoResults" style="display:none;">
            <i class="bi bi-search"></i>
            <p>No products match your search.</p>
        </div>

        <?php if ($pager && $pager->getPageCount('default') > 1): ?>
        <div class="pager-wrap"><?= $pager->links() ?></div>
        <?php endif; ?>

        <?php endif; ?>

    </div><!-- /pg-right -->

</div><!-- /pg-layout -->

<!-- ================================================================
     DELETE CONFIRMATION MODAL
     ================================================================ -->
<div class="pg-modal-overlay" id="deleteModal" style="display:none;">
    <div class="pg-modal">
        <div class="pg-modal-icon">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h3 class="pg-modal-title">Delete Product?</h3>
        <p class="pg-modal-body">You're about to delete <strong id="deleteProductName"></strong>. This action cannot be undone.</p>
        <div class="pg-modal-actions">
            <button class="pg-modal-btn-cancel" onclick="closeDeleteModal()">Cancel</button>
            <button class="pg-modal-btn-confirm" id="deleteConfirmBtn">Delete</button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
<script>
/* ── Filter sidebar toggle (mobile) ── */
function toggleSidebar() {
    document.getElementById('pgFiltersSidebar').classList.toggle('pg-sidebar-open');
}

/* ── Collapsible filter sections ── */
function togglePFSection(bodyId, toggleId) {
    const body = document.getElementById(bodyId);
    const icon = document.getElementById(toggleId + 'Icon');
    body.classList.toggle('pf-collapsed');
    icon.style.transform = body.classList.contains('pf-collapsed') ? 'rotate(-90deg)' : 'rotate(0deg)';
}

/* ── Range slider ── */
function updateRange(val) {
    const v = parseInt(val);
    document.getElementById('rangeBubbleVal').textContent = v.toLocaleString();
    document.getElementById('rangeMax').value = v;
    positionBubble(v);
    clearPriceRadios();
    applyFilters();
}
function syncSlider() {
    const maxInput = parseInt(document.getElementById('rangeMax').value) || 0;
    const slider   = document.getElementById('customRange');
    const clamped  = Math.min(Math.max(maxInput, 0), parseInt(slider.max));
    slider.value   = clamped;
    document.getElementById('rangeBubbleVal').textContent = clamped.toLocaleString();
    positionBubble(clamped);
}
function positionBubble(val) {
    const slider = document.getElementById('customRange');
    const bubble = document.getElementById('rangeBubble');
    const pct    = (val - slider.min) / (slider.max - slider.min);
    const offset = pct * (slider.offsetWidth - 20) + 10;
    bubble.style.left = offset + 'px';
}
function clearPriceRadios() {
    document.querySelectorAll('input[name="pf_price"]').forEach(r => {
        r.checked = false;
        r.closest('.pf-radio')?.classList.remove('checked');
    });
}
function applyCustomRange() {
    clearPriceRadios();
    applyFilters();
}
window.addEventListener('resize', () => {
    const slider = document.getElementById('customRange');
    if (slider) positionBubble(slider.value);
});
setTimeout(() => positionBubble(document.getElementById('customRange').max), 100);

/* ── Live search + enhanced search bar ── */
function pgSearchHandler(query) {
    liveSearch(query);
    const wrap  = document.getElementById('pgSearchWrap');
    const clear = document.getElementById('pgSearchClear');
    if (wrap)  wrap.classList.toggle('has-value', query.length > 0);
}

function clearPgSearch() {
    const input = document.getElementById('pgSearchInput');
    const wrap  = document.getElementById('pgSearchWrap');
    input.value = '';
    wrap.classList.remove('has-value');
    liveSearch('');
    input.focus();
}

function liveSearch(query) {
    const q = query.toLowerCase().trim();
    const cards = document.querySelectorAll('.pgc');
    let visible = 0;
    cards.forEach(c => {
        const name = c.dataset.name || '';
        const cat  = c.dataset.cat  || '';
        const show = !q || name.includes(q) || cat.includes(q);
        c.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    const empty = document.getElementById('pgNoResults');
    if (empty) empty.style.display = visible === 0 ? 'flex' : 'none';
}

/* Keyboard shortcut: '/' focuses search */
document.addEventListener('keydown', function(e) {
    const tag = document.activeElement?.tagName?.toLowerCase();
    if (e.key === '/' && tag !== 'input' && tag !== 'textarea') {
        e.preventDefault();
        document.getElementById('pgSearchInput')?.focus();
    }
});


/* ── Apply filters (client-side) ── */
function applyFilters() {
    const cat    = document.querySelector('input[name="pf_category"]:checked')?.value || '';
    const price  = document.querySelector('input[name="pf_price"]:checked')?.value || '';
    const status = document.querySelector('input[name="pf_status"]:checked')?.value || '';

    let pmin, pmax;
    if (price) {
        // Preset radio selected — also reset custom range UI to full range
        [pmin, pmax] = price.split('|');
        const slider = document.getElementById('customRange');
        document.getElementById('rangeMin').value = 0;
        document.getElementById('rangeMax').value = slider.max;
        slider.value = slider.max;
        document.getElementById('rangeBubbleVal').textContent = parseInt(slider.max).toLocaleString();
        positionBubble(slider.max);
    } else {
        // Custom range inputs
        pmin = parseFloat(document.getElementById('rangeMin').value) || 0;
        pmax = parseFloat(document.getElementById('rangeMax').value);
        if (isNaN(pmax) || pmax <= 0) pmax = 9999999;
    }

    const cards = document.querySelectorAll('.pgc');
    let visible = 0;
    cards.forEach(c => {
        const cCat    = c.dataset.cat;
        const cPrice  = parseFloat(c.dataset.price);
        const cStatus = c.dataset.status;
        const catOk    = !cat    || cCat === cat.toLowerCase();
        const priceOk  = cPrice >= parseFloat(pmin) && cPrice <= parseFloat(pmax);
        const statusOk = !status || cStatus === status;
        const show = catOk && priceOk && statusOk;
        c.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    const empty = document.getElementById('pgNoResults');
    if (empty) empty.style.display = visible === 0 ? 'flex' : 'none';
}

/* ── Delete modal ── */
let pendingForm = null;
function confirmDelete(e, name) {
    e.preventDefault();
    pendingForm = e.target.closest('form');
    document.getElementById('deleteProductName').textContent = name;
    document.getElementById('deleteModal').style.display = 'flex';
    return false;
}
document.getElementById('deleteConfirmBtn').addEventListener('click', () => {
    if (pendingForm) pendingForm.submit();
});
function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
    pendingForm = null;
}
document.getElementById('deleteModal').addEventListener('click', e => {
    if (e.target === e.currentTarget) closeDeleteModal();
});

/* ── Radio label sync ── */
document.querySelectorAll('input[type=radio]').forEach(r => {
    r.addEventListener('change', () => {
        const group = r.name;
        document.querySelectorAll(`input[name="${group}"]`).forEach(s => {
            s.closest('.pf-radio')?.classList.toggle('checked', s.checked);
        });
    });
});
</script>
<?= $this->endSection() ?>
