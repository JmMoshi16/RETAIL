<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<a href="<?= base_url('returns') ?>" class="back-link">
    <i class="bi bi-arrow-left"></i>
    <span>Back to Returns</span>
</a>

<div class="page-header" style="margin-bottom:1.75rem;">
    <div>
        <h1 class="page-title">Process Return</h1>
        <p class="page-subtitle">Select a sale transaction to initiate a product return and restore stock</p>
    </div>
</div>

<?php if (session()->getFlashdata('notif_error')): ?>
<div class="pg-alert pg-alert-error" style="margin-bottom:1.25rem;" id="alertBox">
    <i class="bi bi-exclamation-circle-fill"></i>
    <?= session()->getFlashdata('notif_error') ?>
    <button onclick="this.closest('.pg-alert').remove()" style="margin-left:auto;background:none;border:none;cursor:pointer;font-size:1rem;color:inherit;">×</button>
</div>
<?php endif; ?>

<!-- Inline validation error -->
<div class="pg-alert pg-alert-error" id="jsError" style="display:none;margin-bottom:1.25rem;">
    <i class="bi bi-exclamation-circle-fill"></i>
    <span id="jsErrorMsg"></span>
</div>

<div class="pf-form-layout">

    <!-- ── LEFT: Return Form ── -->
    <div class="pf-form-main">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Return Details</span>
                <span style="font-size:0.72rem;color:var(--text-muted);">* Required fields</span>
            </div>
            <div style="padding:1.5rem;">
                <form action="<?= base_url('returns/store') ?>" method="POST" id="returnForm" novalidate>
                    <?= csrf_field() ?>

                    <!-- Step 1: Select Sale -->
                    <div class="sl-form-step">
                        <div class="sl-step-num">1</div>
                        <div class="sl-step-body">
                            <div class="form-group">
                                <label class="form-label">Select Sale Transaction <span class="pf-required">*</span></label>
                                <div class="sl-select-wrap">
                                    <i class="bi bi-receipt sl-select-icon"></i>
                                    <select name="sale_id" id="saleSelect" class="form-input sl-has-icon" required>
                                        <option value="">— Choose a sale transaction —</option>
                                        <?php foreach ($sales as $s): ?>
                                        <option value="<?= $s['id'] ?>"
                                            data-product="<?= esc($s['product_name'] ?? '') ?>"
                                            data-variant="<?= esc(($s['size'] ?? '') . ' / ' . ($s['color'] ?? '')) ?>"
                                            data-qty="<?= (int)$s['quantity'] ?>"
                                            data-total="<?= (float)$s['total_price'] ?>"
                                            data-unit="<?= (float)$s['unit_price'] ?>"
                                            data-date="<?= date('D, M jS Y', strtotime($s['created_at'])) ?>"
                                            data-id="<?= sprintf('%04d', $s['id']) ?>"
                                            <?= old('sale_id') == $s['id'] ? 'selected' : '' ?>>
                                            Sale #<?= sprintf('%04d', $s['id']) ?> — <?= esc($s['product_name'] ?? '') ?>
                                            (<?= esc($s['size'] ?? '') ?>/<?= esc($s['color'] ?? '') ?>) —
                                            Qty: <?= $s['quantity'] ?> — <?= date('M d, Y', strtotime($s['created_at'])) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <?php if (empty($sales)): ?>
                                <p class="form-hint" style="color:var(--danger);">
                                    <i class="bi bi-exclamation-triangle"></i>
                                    No sale transactions found. <a href="<?= base_url('sales/create') ?>" style="color:var(--accent-orange);">Record a sale first</a>.
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Quantity + Reason -->
                    <div class="sl-form-step">
                        <div class="sl-step-num">2</div>
                        <div class="sl-step-body">
                            <div class="pf-row">
                                <div class="pf-col-6">
                                    <div class="form-group">
                                        <label class="form-label">Return Quantity <span class="pf-required">*</span></label>
                                        <div class="sl-qty-wrap">
                                            <button type="button" class="sl-qty-btn" id="qtyMinus">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                            <input type="number" name="quantity" id="quantityInput"
                                                   class="form-input sl-qty-input"
                                                   value="<?= old('quantity', 1) ?>"
                                                   min="1" required>
                                            <button type="button" class="sl-qty-btn" id="qtyPlus">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>
                                        <div id="qtyInfo" class="form-hint" style="margin-top:0.4rem;">
                                            Select a sale to see available quantity
                                        </div>
                                    </div>
                                </div>
                                <div class="pf-col-6">
                                    <div class="form-group">
                                        <label class="form-label">Return Reason <span class="pf-required">*</span></label>
                                        <div class="sl-select-wrap">
                                            <i class="bi bi-chat-square-text sl-select-icon"></i>
                                            <select name="reason" id="reasonSelect" class="form-input sl-has-icon" required>
                                                <option value="">Select reason...</option>
                                                <option value="Defective" <?= old('reason') === 'Defective' ? 'selected' : '' ?>>🔴 Defective / Damaged</option>
                                                <option value="Wrong Size" <?= old('reason') === 'Wrong Size' ? 'selected' : '' ?>>📏 Wrong Size</option>
                                                <option value="Wrong Color" <?= old('reason') === 'Wrong Color' ? 'selected' : '' ?>>🎨 Wrong Color</option>
                                                <option value="Customer Changed Mind" <?= old('reason') === 'Customer Changed Mind' ? 'selected' : '' ?>>💭 Customer Changed Mind</option>
                                                <option value="Damaged in Transit" <?= old('reason') === 'Damaged in Transit' ? 'selected' : '' ?>>📦 Damaged in Transit</option>
                                                <option value="Counterfeit Suspicion" <?= old('reason') === 'Counterfeit Suspicion' ? 'selected' : '' ?>>🚨 Counterfeit Suspicion</option>
                                                <option value="Other" <?= old('reason') === 'Other' ? 'selected' : '' ?>>📝 Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Reason quick-select chips -->
                            <div class="sl-variant-chips" style="margin-top:0;">
                                <?php
                                $reasons = ['Defective','Wrong Size','Wrong Color','Customer Changed Mind','Damaged in Transit','Other'];
                                foreach ($reasons as $r):
                                ?>
                                <div class="sl-variant-chip rt-reason-chip" onclick="selectReason('<?= $r ?>')"><?= $r ?></div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Notes -->
                    <div class="sl-form-step" style="border-bottom:none;margin-bottom:0;padding-bottom:0;">
                        <div class="sl-step-num">3</div>
                        <div class="sl-step-body">
                            <div class="form-group">
                                <label class="form-label">Additional Notes <span style="color:var(--text-muted);font-weight:400;">(Optional)</span></label>
                                <textarea name="note" class="form-input form-textarea" rows="2"
                                    placeholder="Any additional context about this return..."><?= old('note') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Submit row -->
                    <div class="sl-submit-row">
                        <div class="sl-total-block">
                            <div class="sl-total-label">Refund Amount</div>
                            <div class="sl-total-value" id="refundAmount">₱0.00</div>
                        </div>
                        <div style="display:flex;gap:0.75rem;align-items:center;">
                            <a href="<?= base_url('returns') ?>" class="btn btn-ghost">Cancel</a>
                            <button type="submit" class="btn-create-order" id="submitBtn"
                                style="padding:0.7rem 1.75rem;font-size:0.9rem;background:var(--danger);
                                       box-shadow:0 2px 8px rgba(239,68,68,0.3);opacity:0.55;cursor:not-allowed;"
                                title="Select a sale, quantity and reason to continue">
                                <i class="bi bi-arrow-return-left"></i>
                                <span id="submitLabel">Process Return</span>
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- ── RIGHT: Live summary + Timeline ── -->
    <div class="pf-form-side">

        <!-- Sale summary card -->
        <div class="card sl-summary-card">
            <div class="card-header">
                <span class="card-title">Sale Details</span>
                <i class="bi bi-bag-check" style="color:var(--accent-orange);"></i>
            </div>
            <div style="padding:1.25rem;" id="saleDetailsPanel">
                <div style="text-align:center;padding:1.5rem 0;color:var(--text-muted);font-size:0.82rem;">
                    <i class="bi bi-receipt" style="font-size:1.75rem;display:block;margin-bottom:0.5rem;opacity:0.3;"></i>
                    Select a sale transaction to preview details
                </div>
            </div>
        </div>

        <!-- Return Process card -->
        <div class="card" style="margin-top:1rem;">
            <div class="card-header">
                <span class="card-title">Return Process</span>
                <i class="bi bi-arrow-clockwise" style="color:var(--text-muted);"></i>
            </div>
            <div style="padding:1.25rem;">
                <div class="rt-mini-timeline">
                    <div class="rt-mini-step done">
                        <div class="rt-mini-dot"><i class="bi bi-check-lg"></i></div>
                        <div class="rt-mini-line"></div>
                        <div class="rt-mini-label">Return Requested</div>
                    </div>
                    <div class="rt-mini-step pending">
                        <div class="rt-mini-dot"></div>
                        <div class="rt-mini-line"></div>
                        <div class="rt-mini-label">Return Approved</div>
                    </div>
                    <div class="rt-mini-step pending">
                        <div class="rt-mini-dot"></div>
                        <div class="rt-mini-line"></div>
                        <div class="rt-mini-label">Pick Up Scheduled</div>
                    </div>
                    <div class="rt-mini-step pending last">
                        <div class="rt-mini-dot"></div>
                        <div class="rt-mini-label">Refund Processed</div>
                    </div>
                </div>

                <div style="margin-top:1.25rem;padding-top:1rem;border-top:1px solid var(--border);">
                    <ul class="pf-tips-list">
                        <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Stock is automatically restored on approval</li>
                        <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Return is logged with your user ID</li>
                        <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Cannot exceed original sold quantity</li>
                        <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Partial returns are fully supported</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Progress indicator -->
        <div class="card" style="margin-top:1rem;">
            <div style="padding:1rem 1.25rem;">
                <div style="font-size:0.72rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.75rem;">
                    Form Completion
                </div>
                <div id="progressSteps">
                    <div class="rt-check-step" id="step-sale">
                        <i class="bi bi-circle" style="color:var(--text-muted);font-size:0.85rem;"></i>
                        <span style="font-size:0.8rem;color:var(--text-muted);">Select a sale</span>
                    </div>
                    <div class="rt-check-step" id="step-qty">
                        <i class="bi bi-circle" style="color:var(--text-muted);font-size:0.85rem;"></i>
                        <span style="font-size:0.8rem;color:var(--text-muted);">Set quantity</span>
                    </div>
                    <div class="rt-check-step" id="step-reason">
                        <i class="bi bi-circle" style="color:var(--text-muted);font-size:0.85rem;"></i>
                        <span style="font-size:0.8rem;color:var(--text-muted);">Choose reason</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<style>
.rt-check-step {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.35rem 0;
}
.rt-check-step.done i { color: var(--success) !important; }
.rt-check-step.done span { color: var(--text-heading) !important; font-weight: 600; }
.rt-check-step.error i { color: var(--danger) !important; }
.rt-check-step.error span { color: var(--danger) !important; }

/* Submit button states */
#submitBtn.ready {
    opacity: 1 !important;
    cursor: pointer !important;
    box-shadow: 0 4px 14px rgba(239,68,68,0.4) !important;
    transform: none;
}
#submitBtn.ready:hover {
    background: #dc2626 !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(239,68,68,0.45) !important;
}
</style>

<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
<script>
(function () {
    'use strict';

    /* ── DOM refs ── */
    const saleSelect    = document.getElementById('saleSelect');
    const quantityInput = document.getElementById('quantityInput');
    const qtyInfo       = document.getElementById('qtyInfo');
    const submitBtn     = document.getElementById('submitBtn');
    const submitLabel   = document.getElementById('submitLabel');
    const refundAmount  = document.getElementById('refundAmount');
    const reasonSelect  = document.getElementById('reasonSelect');
    const detailsPanel  = document.getElementById('saleDetailsPanel');
    const jsError       = document.getElementById('jsError');
    const jsErrorMsg    = document.getElementById('jsErrorMsg');

    /* ── State ── */
    let maxQty    = 0;
    let unitPrice = 0;

    /* ══════════════════════════════════════
       STEP CHECKER — marks each checklist item
    ══════════════════════════════════════ */
    function checkStep(id, done, error) {
        const el = document.getElementById(id);
        if (!el) return;
        const icon = el.querySelector('i');
        const text = el.querySelector('span');
        el.classList.remove('done', 'error');
        if (done) {
            el.classList.add('done');
            icon.className = 'bi bi-check-circle-fill';
        } else if (error) {
            el.classList.add('error');
            icon.className = 'bi bi-x-circle-fill';
        } else {
            icon.className = 'bi bi-circle';
        }
    }

    /* ══════════════════════════════════════
       SUBMIT BUTTON STATE
    ══════════════════════════════════════ */
    function updateSubmitState() {
        const hasSale   = saleSelect.value !== '';
        const qty       = parseInt(quantityInput.value) || 0;
        const hasQty    = qty >= 1 && (maxQty === 0 || qty <= maxQty);
        const hasReason = reasonSelect.value !== '';

        /* Update checklist */
        checkStep('step-sale',   hasSale,  !hasSale && saleSelect.dataset.touched);
        checkStep('step-qty',    hasSale && hasQty,  hasSale && !hasQty);
        checkStep('step-reason', hasReason, !hasReason && reasonSelect.dataset.touched);

        const allGood = hasSale && hasQty && hasReason;

        if (allGood) {
            submitBtn.classList.add('ready');
            submitBtn.removeAttribute('disabled');
            submitBtn.title = 'Click to process this return';
        } else {
            submitBtn.classList.remove('ready');
            /* Do NOT set disabled — allow form submit, server validates */
            submitBtn.title = !hasSale   ? 'Please select a sale transaction'
                            : !hasQty    ? 'Please enter a valid quantity'
                            : 'Please select a return reason';
        }

        return allGood;
    }

    /* ══════════════════════════════════════
       REFUND AMOUNT
    ══════════════════════════════════════ */
    function updateRefund() {
        const qty   = parseInt(quantityInput.value) || 0;
        const total = unitPrice * qty;
        refundAmount.textContent = '₱' + total.toLocaleString('en-PH', { minimumFractionDigits: 2 });
        updateSubmitState();
    }

    /* ══════════════════════════════════════
       SALE SELECT HANDLER
    ══════════════════════════════════════ */
    saleSelect.addEventListener('change', function () {
        saleSelect.dataset.touched = '1';
        const opt = this.selectedOptions[0];

        if (!opt || !opt.value) {
            maxQty    = 0;
            unitPrice = 0;
            qtyInfo.textContent = 'Select a sale to see available quantity';
            qtyInfo.style.color = 'var(--text-muted)';
            refundAmount.textContent = '₱0.00';
            detailsPanel.innerHTML = `
                <div style="text-align:center;padding:1.5rem 0;color:var(--text-muted);font-size:0.82rem;">
                    <i class="bi bi-receipt" style="font-size:1.75rem;display:block;margin-bottom:0.5rem;opacity:0.3;"></i>
                    Select a sale transaction to preview details
                </div>`;
            updateSubmitState();
            return;
        }

        maxQty    = parseInt(opt.dataset.qty)   || 0;
        unitPrice = parseFloat(opt.dataset.unit) || 0;

        /* Reset quantity to 1 when a new sale is picked */
        quantityInput.value = 1;
        quantityInput.max   = maxQty;

        qtyInfo.innerHTML = `Max returnable: <strong>${maxQty}</strong> unit${maxQty !== 1 ? 's' : ''}`;
        qtyInfo.style.color = 'var(--text-muted)';

        const total = parseFloat(opt.dataset.total) || 0;

        detailsPanel.innerHTML = `
            <div class="sl-summary-item">
                <span class="sl-summary-label">Transaction</span>
                <span class="sl-summary-val" style="font-family:monospace;">#MWA${opt.dataset.id}</span>
            </div>
            <div class="sl-summary-item">
                <span class="sl-summary-label">Product</span>
                <span class="sl-summary-val">${opt.dataset.product}</span>
            </div>
            <div class="sl-summary-item">
                <span class="sl-summary-label">Variant</span>
                <span class="sl-summary-val">${opt.dataset.variant}</span>
            </div>
            <div class="sl-summary-item">
                <span class="sl-summary-label">Sold Qty</span>
                <span class="sl-summary-val">${opt.dataset.qty} units</span>
            </div>
            <div class="sl-summary-item">
                <span class="sl-summary-label">Unit Price</span>
                <span class="sl-summary-val">₱${parseFloat(opt.dataset.unit).toLocaleString('en-PH',{minimumFractionDigits:2})}</span>
            </div>
            <div class="sl-summary-item">
                <span class="sl-summary-label">Sale Total</span>
                <span class="sl-summary-val">₱${total.toLocaleString('en-PH',{minimumFractionDigits:2})}</span>
            </div>
            <div class="sl-summary-item">
                <span class="sl-summary-label">Sale Date</span>
                <span class="sl-summary-val">${opt.dataset.date}</span>
            </div>
            <div class="sl-summary-divider"></div>
            <div class="sl-summary-item sl-summary-total">
                <span>Max Refund</span>
                <span style="color:var(--danger);">₱${total.toLocaleString('en-PH',{minimumFractionDigits:2})}</span>
            </div>`;

        updateRefund();
    });

    /* ══════════════════════════════════════
       QTY STEPPER
    ══════════════════════════════════════ */
    document.getElementById('qtyMinus').addEventListener('click', function () {
        const v = parseInt(quantityInput.value) || 1;
        if (v > 1) {
            quantityInput.value = v - 1;
            updateRefund();
        }
    });

    document.getElementById('qtyPlus').addEventListener('click', function () {
        const v   = parseInt(quantityInput.value) || 1;
        const max = maxQty || 999;
        if (v < max) {
            quantityInput.value = v + 1;
            updateRefund();
        } else {
            qtyInfo.innerHTML = `<span style="color:var(--danger);">Cannot exceed ${maxQty} unit${maxQty !== 1 ? 's' : ''}</span>`;
        }
    });

    quantityInput.addEventListener('input', function () {
        const v = parseInt(this.value) || 0;
        if (maxQty > 0 && v > maxQty) {
            this.value = maxQty;
            qtyInfo.innerHTML = `<span style="color:var(--danger);">Max: ${maxQty} units</span>`;
        }
        updateRefund();
    });

    /* ══════════════════════════════════════
       REASON SELECT
    ══════════════════════════════════════ */
    reasonSelect.addEventListener('change', function () {
        reasonSelect.dataset.touched = '1';
        /* Sync chips */
        document.querySelectorAll('.rt-reason-chip').forEach(c => {
            c.classList.toggle('active', c.textContent.trim() === this.value);
        });
        updateSubmitState();
    });

    /* ══════════════════════════════════════
       REASON CHIP
    ══════════════════════════════════════ */
    window.selectReason = function (reason) {
        reasonSelect.value = reason;
        reasonSelect.dataset.touched = '1';
        document.querySelectorAll('.rt-reason-chip').forEach(c => {
            c.classList.toggle('active', c.textContent.trim() === reason);
        });
        updateSubmitState();
    };

    /* ══════════════════════════════════════
       FORM SUBMIT — client-side guard
    ══════════════════════════════════════ */
    document.getElementById('returnForm').addEventListener('submit', function (e) {
        jsError.style.display = 'none';

        const hasSale   = saleSelect.value !== '';
        const qty       = parseInt(quantityInput.value) || 0;
        const hasQty    = qty >= 1;
        const hasReason = reasonSelect.value !== '';

        if (!hasSale) {
            e.preventDefault();
            showError('Please select a sale transaction.');
            saleSelect.focus();
            return;
        }
        if (!hasQty || (maxQty > 0 && qty > maxQty)) {
            e.preventDefault();
            showError(maxQty > 0
                ? `Quantity must be between 1 and ${maxQty}.`
                : 'Please enter a valid quantity.');
            quantityInput.focus();
            return;
        }
        if (!hasReason) {
            e.preventDefault();
            showError('Please select a return reason.');
            reasonSelect.focus();
            return;
        }

        /* All good — show loading state */
        submitBtn.classList.add('ready');
        submitBtn.disabled = true;
        submitLabel.textContent = 'Processing…';
        submitBtn.style.opacity = '0.75';
    });

    function showError(msg) {
        jsErrorMsg.textContent = msg;
        jsError.style.display  = 'flex';
        jsError.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    /* ── Init: run once on page load ── */
    updateSubmitState();

    /* Auto-restore old() values after redirect-back */
    <?php if (old('sale_id')): ?>
    saleSelect.value = '<?= old('sale_id') ?>';
    saleSelect.dispatchEvent(new Event('change'));
    <?php endif; ?>
    <?php if (old('reason')): ?>
    reasonSelect.value = '<?= old('reason') ?>';
    reasonSelect.dispatchEvent(new Event('change'));
    <?php endif; ?>
})();
</script>
<?= $this->endSection() ?>