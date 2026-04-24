<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<a href="<?= base_url('sales') ?>" class="back-link">
    <i class="bi bi-arrow-left"></i>
    <span>Back to Sales</span>
</a>

<div class="page-header" style="margin-bottom:1.75rem;">
    <div>
        <h1 class="page-title">Record Sale</h1>
        <p class="page-subtitle">Select a product, choose a variant, and enter the quantity</p>
    </div>
</div>

<?php if (session()->getFlashdata('notif_error')): ?>
<div class="pg-alert pg-alert-error" style="margin-bottom:1.25rem;">
    <i class="bi bi-exclamation-circle-fill"></i>
    <?= session()->getFlashdata('notif_error') ?>
</div>
<?php endif; ?>

<div class="pf-form-layout">

    <!-- ── LEFT: Sale Form ── -->
    <div class="pf-form-main">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Transaction Details</span>
                <span style="font-size:0.72rem;color:var(--text-muted);">* Required fields</span>
            </div>
            <div style="padding:1.5rem;">
                <form action="<?= base_url('sales/store') ?>" method="POST" id="saleForm">
                    <?= csrf_field() ?>

                    <!-- Step 1: Product -->
                    <div class="sl-form-step">
                        <div class="sl-step-num">1</div>
                        <div class="sl-step-body">
                            <div class="form-group">
                                <label class="form-label">Select Product <span class="pf-required">*</span></label>
                                <div class="sl-select-wrap">
                                    <i class="bi bi-box-seam sl-select-icon"></i>
                                    <select name="product_id" id="productSelect" class="form-input sl-has-icon" required>
                                        <option value="">Choose a product...</option>
                                        <?php foreach ($products as $p): ?>
                                        <option value="<?= $p['id'] ?>"><?= esc($p['product_name']) ?> (<?= esc($p['sku']) ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Variant -->
                    <div class="sl-form-step">
                        <div class="sl-step-num">2</div>
                        <div class="sl-step-body">
                            <div class="form-group">
                                <label class="form-label">Select Variant <span class="pf-required">*</span></label>
                                <div class="sl-select-wrap">
                                    <i class="bi bi-palette sl-select-icon"></i>
                                    <select name="variant_id" id="variantSelect" class="form-input sl-has-icon" required disabled>
                                        <option value="">Select a product first...</option>
                                    </select>
                                </div>
                                <div id="stockInfo" class="form-hint" style="margin-top:0.4rem;"></div>
                            </div>

                            <!-- Variant chips (shown after product selected) -->
                            <div id="variantChips" class="sl-variant-chips" style="display:none;"></div>
                        </div>
                    </div>

                    <!-- Step 3: Quantity + Total -->
                    <div class="sl-form-step">
                        <div class="sl-step-num">3</div>
                        <div class="sl-step-body">
                            <div class="pf-row">
                                <div class="pf-col-6">
                                    <div class="form-group">
                                        <label class="form-label">Quantity <span class="pf-required">*</span></label>
                                        <div class="sl-qty-wrap">
                                            <button type="button" class="sl-qty-btn" id="qtyMinus">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                            <input type="number" name="quantity" id="quantityInput"
                                                   class="form-input sl-qty-input" value="1" min="1" required>
                                            <button type="button" class="sl-qty-btn" id="qtyPlus">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="pf-col-6">
                                    <div class="form-group">
                                        <label class="form-label">Unit Price</label>
                                        <div class="sl-price-display" id="unitPriceDisplay">—</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Note -->
                    <div class="form-group" style="margin-top:0.5rem;">
                        <label class="form-label">Note <span style="color:var(--text-muted);font-weight:400;">(Optional)</span></label>
                        <textarea name="note" class="form-input form-textarea" rows="2" placeholder="Any additional notes about this sale..."><?= old('note') ?></textarea>
                    </div>

                    <!-- Total + Submit -->
                    <div class="sl-submit-row">
                        <div class="sl-total-block">
                            <div class="sl-total-label">Total Amount</div>
                            <div class="sl-total-value" id="totalAmount">₱0.00</div>
                        </div>
                        <div style="display:flex;gap:0.75rem;align-items:center;">
                            <a href="<?= base_url('sales') ?>" class="btn btn-ghost">Cancel</a>
                            <button type="submit" class="btn-create-order" id="submitBtn" disabled style="padding:0.7rem 1.5rem;font-size:0.9rem;">
                                <i class="bi bi-check-lg"></i> Record Sale
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- ── RIGHT: Summary + Tips ── -->
    <div class="pf-form-side">

        <!-- Live sale summary card -->
        <div class="card sl-summary-card" id="summaryCard">
            <div class="card-header">
                <span class="card-title">Sale Summary</span>
                <i class="bi bi-receipt" style="color:var(--accent-orange);"></i>
            </div>
            <div style="padding:1.25rem;">
                <div class="sl-summary-item">
                    <span class="sl-summary-label">Product</span>
                    <span class="sl-summary-val" id="sumProduct">—</span>
                </div>
                <div class="sl-summary-item">
                    <span class="sl-summary-label">Variant</span>
                    <span class="sl-summary-val" id="sumVariant">—</span>
                </div>
                <div class="sl-summary-item">
                    <span class="sl-summary-label">Unit Price</span>
                    <span class="sl-summary-val" id="sumPrice">—</span>
                </div>
                <div class="sl-summary-item">
                    <span class="sl-summary-label">Quantity</span>
                    <span class="sl-summary-val" id="sumQty">—</span>
                </div>
                <div class="sl-summary-divider"></div>
                <div class="sl-summary-item sl-summary-total">
                    <span>Total</span>
                    <span id="sumTotal">₱0.00</span>
                </div>
                <!-- Stock bar -->
                <div id="stockBarWrap" style="margin-top:1rem;display:none;">
                    <div style="display:flex;justify-content:space-between;font-size:0.72rem;color:var(--text-muted);margin-bottom:0.35rem;">
                        <span>Stock Available</span>
                        <span id="stockBarLabel">—</span>
                    </div>
                    <div style="height:6px;background:#e5e7eb;border-radius:3px;overflow:hidden;">
                        <div id="stockBar" style="height:100%;background:var(--accent-orange);border-radius:3px;transition:width 0.3s;width:0%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tips card -->
        <div class="card" style="margin-top:1rem;">
            <div class="card-header">
                <span class="card-title">Sale Process</span>
                <i class="bi bi-info-circle" style="color:var(--text-muted);"></i>
            </div>
            <div style="padding:1.25rem;">
                <ul class="pf-tips-list">
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Select a product from the dropdown</li>
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Choose the size/color variant</li>
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Enter quantity — stock is validated live</li>
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Stock is automatically deducted on save</li>
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Transaction is logged with your user ID</li>
                </ul>
            </div>
        </div>

    </div>
</div>

<!-- Variant data embedded for JS -->
<script>
const variantMap = <?= json_encode($variantsByProduct) ?>;
</script>

<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
<script>
const productSelect  = document.getElementById('productSelect');
const variantSelect  = document.getElementById('variantSelect');
const quantityInput  = document.getElementById('quantityInput');
const stockInfo      = document.getElementById('stockInfo');
const totalAmountEl  = document.getElementById('totalAmount');
const unitPriceEl    = document.getElementById('unitPriceDisplay');
const submitBtn      = document.getElementById('submitBtn');
const variantChips   = document.getElementById('variantChips');

// Summary els
const sumProduct = document.getElementById('sumProduct');
const sumVariant = document.getElementById('sumVariant');
const sumPrice   = document.getElementById('sumPrice');
const sumQty     = document.getElementById('sumQty');
const sumTotal   = document.getElementById('sumTotal');
const stockBar   = document.getElementById('stockBar');
const stockBarLabel = document.getElementById('stockBarLabel');
const stockBarWrap  = document.getElementById('stockBarWrap');

let selectedVariant = null;
let maxStock = 0;

/* ── Qty stepper ── */
document.getElementById('qtyMinus').addEventListener('click', () => {
    const v = parseInt(quantityInput.value) || 1;
    if (v > 1) { quantityInput.value = v - 1; updateTotal(); }
});
document.getElementById('qtyPlus').addEventListener('click', () => {
    const v = parseInt(quantityInput.value) || 1;
    if (!maxStock || v < maxStock) { quantityInput.value = v + 1; updateTotal(); }
});

/* ── Product change ── */
productSelect.addEventListener('change', function() {
    const pid = this.value;
    variantSelect.innerHTML = '<option value="">Select variant...</option>';
    variantSelect.disabled  = !pid;
    variantChips.style.display = 'none';
    variantChips.innerHTML = '';
    selectedVariant = null;
    maxStock = 0;
    stockInfo.textContent = '';
    stockBarWrap.style.display = 'none';
    updateTotal();

    const productText = this.selectedOptions[0]?.textContent || '—';
    sumProduct.textContent = pid ? productText.split('(')[0].trim() : '—';
    sumVariant.textContent = '—';
    sumPrice.textContent   = '—';
    unitPriceEl.textContent = '—';

    if (!pid || !variantMap[pid]) return;

    const variants = variantMap[pid];
    variants.forEach(v => {
        const opt = document.createElement('option');
        opt.value = v.id;
        opt.textContent = `${v.size} / ${v.color} — Stock: ${v.stock} — ₱${parseFloat(v.price).toLocaleString('en-PH', {minimumFractionDigits:2})}`;
        opt.dataset.stock = v.stock;
        opt.dataset.price = v.price;
        opt.dataset.size  = v.size;
        opt.dataset.color = v.color;
        variantSelect.appendChild(opt);
    });
    variantSelect.disabled = false;

    // Render chips
    if (variants.length) {
        variantChips.style.display = 'flex';
        variants.forEach(v => {
            const chip = document.createElement('div');
            chip.className = 'sl-variant-chip';
            chip.innerHTML = `<span class="sl-chip-size">${v.size}</span><span class="sl-chip-color" style="background:${isValidColor(v.color) ? v.color : '#' + md5hex(v.color)}"></span>`;
            chip.title = `${v.size} / ${v.color} — Stock: ${v.stock}`;
            chip.dataset.variantId = v.id;
            chip.addEventListener('click', () => {
                variantSelect.value = v.id;
                variantSelect.dispatchEvent(new Event('change'));
                document.querySelectorAll('.sl-variant-chip').forEach(c => c.classList.remove('active'));
                chip.classList.add('active');
            });
            variantChips.appendChild(chip);
        });
    }
});

/* ── Variant change ── */
variantSelect.addEventListener('change', function() {
    const opt = this.selectedOptions[0];
    if (!opt || !opt.value) {
        selectedVariant = null; maxStock = 0;
        stockInfo.textContent = '';
        stockBarWrap.style.display = 'none';
        unitPriceEl.textContent = '—';
        sumVariant.textContent = '—'; sumPrice.textContent = '—';
        updateTotal(); return;
    }

    maxStock = parseInt(opt.dataset.stock);
    selectedVariant = { stock: maxStock, price: parseFloat(opt.dataset.price), size: opt.dataset.size, color: opt.dataset.color };
    quantityInput.max = maxStock;
    if (parseInt(quantityInput.value) > maxStock) quantityInput.value = maxStock;

    // Stock info
    const lowStock = maxStock < 5;
    stockInfo.textContent = `Available stock: ${maxStock} unit${maxStock !== 1 ? 's' : ''}`;
    stockInfo.style.color = lowStock ? 'var(--danger)' : 'var(--text-muted)';

    // Stock bar
    stockBarWrap.style.display = 'block';
    const pct = Math.min(100, (maxStock / 50) * 100);
    stockBar.style.width = pct + '%';
    stockBar.style.background = lowStock ? 'var(--danger)' : 'var(--accent-orange)';
    stockBarLabel.textContent = maxStock + ' units';

    const price = selectedVariant.price;
    unitPriceEl.textContent = '₱' + price.toLocaleString('en-PH', {minimumFractionDigits:2});
    sumVariant.textContent = `${selectedVariant.size} / ${selectedVariant.color}`;
    sumPrice.textContent   = '₱' + price.toLocaleString('en-PH', {minimumFractionDigits:2});

    // Sync chip
    document.querySelectorAll('.sl-variant-chip').forEach(c => {
        c.classList.toggle('active', c.dataset.variantId == opt.value);
    });

    updateTotal();
});

quantityInput.addEventListener('input', updateTotal);

function updateTotal() {
    const qty = parseInt(quantityInput.value) || 0;
    sumQty.textContent = qty || '—';

    if (!selectedVariant || qty <= 0) {
        totalAmountEl.textContent = '₱0.00';
        sumTotal.textContent = '₱0.00';
        submitBtn.disabled = true;
        return;
    }

    const total = selectedVariant.price * qty;
    const fmt   = '₱' + total.toLocaleString('en-PH', {minimumFractionDigits:2});
    totalAmountEl.textContent = fmt;
    sumTotal.textContent = fmt;
    submitBtn.disabled = qty <= 0 || qty > selectedVariant.stock;
}

/* helpers */
function isValidColor(c) {
    const s = new Option().style; s.color = c; return s.color !== '';
}
function md5hex(str) {
    let h = 0;
    for (let i = 0; i < str.length; i++) h = Math.imul(31, h) + str.charCodeAt(i) | 0;
    return Math.abs(h).toString(16).padStart(6,'0').substring(0,6);
}
</script>
<?= $this->endSection() ?>