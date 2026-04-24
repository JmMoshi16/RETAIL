<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$returnsChartLabels = json_encode(array_column($monthlyReturns ?? [], 'label'));
$returnsChartData   = json_encode(array_column($monthlyReturns ?? [], 'count'));

// Reason chart
$reasonLabels = json_encode(array_column($reasonBreakdown ?? [], 'reason'));
$reasonCounts = json_encode(array_column($reasonBreakdown ?? [], 'cnt'));
$reasonColors = ['#f0481c','#1a1a1a','#22c55e','#f59e0b','#6366f1','#ec4899'];
?>

<!-- ================================================================
     PAGE HEADER
     ================================================================ -->
<div class="sl-header">
    <div>
        <h1 class="sl-title">Returns</h1>
        <p class="sl-subtitle">Manage product returns, refunds and stock restoration</p>
    </div>
    <a href="<?= base_url('returns/create') ?>" class="btn-create-order">
        <i class="bi bi-arrow-return-left"></i> Process Return
    </a>
</div>

<?php if (session()->getFlashdata('notif_success')): ?>
<div class="pg-alert pg-alert-success" style="margin-bottom:1.25rem;">
    <i class="bi bi-check-circle-fill"></i>
    <?= session()->getFlashdata('notif_success') ?>
</div>
<?php endif; ?>

<?php if (session()->getFlashdata('notif_error')): ?>
<div class="pg-alert pg-alert-error" style="margin-bottom:1.25rem;">
    <i class="bi bi-exclamation-circle-fill"></i>
    <?= session()->getFlashdata('notif_error') ?>
</div>
<?php endif; ?>

<!-- ================================================================
     STAT CARDS ROW
     ================================================================ -->
<div class="rt-stats-row">

    <!-- Total Returns -->
    <div class="stat-card stat-card-dark" style="border-radius:16px;">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-label">Total Returns</div>
                <div class="stat-card-value"><?= number_format($totalReturns) ?></div>
                <div class="stat-card-sub">All-time processed</div>
            </div>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:0.5rem;">
                <i class="bi bi-arrow-return-left" style="font-size:1.25rem;opacity:0.5;"></i>
                <span class="stat-card-change">
                    <i class="bi bi-calendar-day"></i> <?= $todayReturns ?> today
                </span>
            </div>
        </div>
        <div class="stat-chart-area">
            <canvas id="returnSparkline" height="50"></canvas>
        </div>
    </div>

    <!-- Total Refund Value -->
    <div class="stat-card stat-card-orange" style="border-radius:16px;">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-label" style="color:rgba(255,255,255,0.75);">Refund Value</div>
                <div class="stat-card-value" style="color:#fff;">₱<?= number_format($refundValue, 2) ?></div>
                <div class="stat-card-sub" style="color:rgba(255,255,255,0.55);">Total amount refunded</div>
            </div>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:0.5rem;">
                <i class="bi bi-cash-coin" style="font-size:1.25rem;color:rgba(255,255,255,0.4);"></i>
                <span class="stat-card-change" style="background:rgba(255,255,255,0.25);color:#fff;">
                    <i class="bi bi-arrow-return-left"></i> refunded
                </span>
            </div>
        </div>
        <!-- Refund bar -->
        <div class="split-bar-wrapper">
            <div class="split-bar">
                <div class="men" style="width:<?= $totalReturns > 0 ? min(85, round($monthReturns / max(1,$totalReturns) * 100)) : 20 ?>%;"></div>
                <div class="women" style="flex:1;"></div>
            </div>
            <div class="split-label" style="color:rgba(255,255,255,0.8);">
                <div class="split-legend">
                    <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#fff;opacity:0.9;"></span>
                    <?= $monthReturns ?> this month
                </div>
                <div class="split-legend">
                    <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:rgba(0,0,0,0.4);"></span>
                    <?= $totalReturns - $monthReturns ?> prior
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Restored -->
    <div class="stat-card stat-card-light" style="border-radius:16px;">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-label" style="color:var(--text-muted);">Stock Restored</div>
                <div class="stat-card-value" style="color:var(--text-heading);"><?= number_format($stockRestored) ?></div>
                <div class="stat-card-sub" style="color:var(--text-muted);">Units back in inventory</div>
            </div>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:0.4rem;">
                <i class="bi bi-box-arrow-in-down" style="font-size:1.25rem;color:var(--text-muted);"></i>
                <span style="display:inline-flex;align-items:center;gap:0.2rem;font-size:0.7rem;font-weight:600;color:var(--success);background:#dcfce7;padding:0.15rem 0.5rem;border-radius:999px;">
                    <i class="bi bi-arrow-up-short"></i> restored
                </span>
            </div>
        </div>
        <!-- Mini heatmap dots -->
        <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:3px;margin-top:1.25rem;">
            <?php
            $maxR = max(array_column($monthlyReturns ?? [], 'count') ?: [1]);
            for ($d = 0; $d < 28; $d++):
                $v  = isset($monthlyReturns[$d % count($monthlyReturns ?? [1])]) ? $monthlyReturns[$d % count($monthlyReturns)]['count'] : 0;
                $op = $maxR > 0 ? max(0.06, min(0.85, $v / $maxR)) : 0.06;
            ?>
            <div style="height:10px;border-radius:2px;background:rgba(26,26,26,<?= number_format($op,2) ?>);"></div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Top Return Reason -->
    <div class="rt-reason-card">
        <div class="rt-reason-icon"><i class="bi bi-pie-chart-fill"></i></div>
        <div style="font-size:0.72rem;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);margin-bottom:0.35rem;">Top Reason</div>
        <div style="font-size:1rem;font-weight:700;color:var(--text-heading);margin-bottom:0.5rem;"><?= esc($topReason) ?></div>
        <div style="height:80px;position:relative;">
            <canvas id="reasonDonut"></canvas>
        </div>
    </div>

</div>

<!-- ================================================================
     MAIN LAYOUT: Timeline Cards + Sidebar
     ================================================================ -->
<div class="rt-main-layout">

    <!-- ── LEFT: Return Timeline Cards ── -->
    <div class="rt-timeline-section">

        <!-- Search + Filter toolbar -->
        <div class="rt-toolbar">
            <div class="pg-search-wrap" style="max-width:360px;">
                <i class="bi bi-search pg-search-icon"></i>
                <input type="text" id="rtSearch" placeholder="Search by product, reason, ID..." class="pg-search-input" oninput="filterReturns(this.value)">
            </div>
            <div class="rt-filter-pills" id="rtFilterPills">
                <button class="pill-tab active" onclick="setFilter(this,'all')">All</button>
                <button class="pill-tab" onclick="setFilter(this,'Defective')">Defective</button>
                <button class="pill-tab" onclick="setFilter(this,'Wrong Size')">Wrong Size</button>
                <button class="pill-tab" onclick="setFilter(this,'Damaged in Transit')">Damaged</button>
                <button class="pill-tab" onclick="setFilter(this,'Other')">Other</button>
            </div>
        </div>

        <!-- Return count badge -->
        <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:1rem;">
            Showing <strong id="rtCount" style="color:var(--text-heading);"><?= count($returns) ?></strong> return<?= count($returns) !== 1 ? 's' : '' ?>
        </div>

        <!-- Timeline cards -->
        <div class="rt-cards-grid" id="rtCardsGrid">
            <?php if (empty($returns)): ?>
            <div class="pg-empty" style="grid-column:1/-1;">
                <i class="bi bi-arrow-return-left"></i>
                <p>No returns processed yet.</p>
                <a href="<?= base_url('returns/create') ?>" class="btn-create-order" style="font-size:0.82rem;">
                    <i class="bi bi-plus"></i> Process First Return
                </a>
            </div>
            <?php else: foreach ($returns as $r):
                // Build 4-step timeline dates
                $createdAt  = strtotime($r['created_at']);
                $step1 = date('D, jS M Y, g:i A', $createdAt);
                $step2 = date('D, jS M Y, g:i A', $createdAt + 259200);  // +3 days
                $step3 = date('D, jS M Y, g:i A', $createdAt + 518400);  // +6 days
                $step4 = date('D, jS M Y, g:i A', $createdAt + 604800);  // +7 days
                $refundAmt = $r['quantity'] * ($r['total_price'] / max(1, $r['sale_qty']));
            ?>
            <div class="rt-card" data-product="<?= strtolower(esc($r['product_name'] ?? '')) ?>" data-reason="<?= strtolower(esc($r['reason'] ?? '')) ?>" data-id="<?= $r['id'] ?>">

                <!-- Card Header -->
                <div class="rt-card-header">
                    <div>
                        <div class="rt-transaction-id">Transaction ID — #MWA<?= sprintf('%04d', $r['id']) ?></div>
                        <div class="rt-card-date"><?= $step1 ?></div>
                        <div class="rt-card-meta">
                            <span><?= esc($r['product_name'] ?? '—') ?></span>
                            <span class="rt-meta-dot">·</span>
                            <span>Qty — <?= $r['quantity'] ?></span>
                        </div>
                    </div>
                    <div class="rt-card-amount">₱<?= number_format($refundAmt, 2) ?></div>
                </div>

                <!-- Divider -->
                <div class="rt-card-divider"></div>

                <!-- Refund status badge -->
                <div class="rt-refund-status">
                    <i class="bi bi-check-circle-fill" style="color:var(--success);"></i>
                    Refund Processed
                </div>

                <!-- 4-step Timeline -->
                <div class="rt-timeline">

                    <div class="rt-tl-step completed">
                        <div class="rt-tl-dot"><i class="bi bi-check-lg"></i></div>
                        <div class="rt-tl-line"></div>
                        <div class="rt-tl-content">
                            <div class="rt-tl-label">Return Requested</div>
                            <div class="rt-tl-date"><?= $step1 ?></div>
                        </div>
                    </div>

                    <div class="rt-tl-step completed">
                        <div class="rt-tl-dot"><i class="bi bi-check-lg"></i></div>
                        <div class="rt-tl-line"></div>
                        <div class="rt-tl-content">
                            <div class="rt-tl-label">Return Approved</div>
                            <div class="rt-tl-date"><?= $step2 ?></div>
                        </div>
                    </div>

                    <div class="rt-tl-step completed">
                        <div class="rt-tl-dot"><i class="bi bi-check-lg"></i></div>
                        <div class="rt-tl-line"></div>
                        <div class="rt-tl-content">
                            <div class="rt-tl-label">Pick Up Scheduled</div>
                            <div class="rt-tl-date"><?= $step3 ?></div>
                        </div>
                    </div>

                    <div class="rt-tl-step completed last">
                        <div class="rt-tl-dot"><i class="bi bi-check-lg"></i></div>
                        <div class="rt-tl-content">
                            <div class="rt-tl-label">Refund Processed</div>
                            <div class="rt-tl-date"><?= $step4 ?></div>
                        </div>
                    </div>

                </div>

                <!-- Card Footer: Reason badge + processed by -->
                <div class="rt-card-footer">
                    <span class="rt-reason-badge"><?= esc($r['reason'] ?? 'Other') ?></span>
                    <span class="rt-processed-by">
                        <i class="bi bi-person-circle"></i>
                        <?= esc($r['processed_by_name'] ?? '—') ?>
                    </span>
                </div>

            </div>
            <?php endforeach; endif; ?>
        </div>

        <!-- No results state -->
        <div class="pg-empty" id="rtNoResults" style="display:none;">
            <i class="bi bi-search"></i>
            <p>No returns match your search.</p>
        </div>

    </div>

    <!-- ── RIGHT: Sidebar (Order Status + Reason Chart) ── -->
    <div class="rt-sidebar">

        <!-- Order delivery status card (matches reference right panel) -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Order Status Tracker</span>
                <i class="bi bi-truck" style="color:var(--accent-orange);"></i>
            </div>
            <div style="padding:1.25rem;">

                <?php if (!empty($returns)): $latest = $returns[0]; ?>
                <!-- Latest return order -->
                <div style="font-size:0.82rem;font-weight:700;color:var(--text-heading);margin-bottom:0.15rem;">
                    <?= esc($latest['product_name'] ?? 'Product') ?>
                </div>
                <div style="font-size:0.72rem;color:var(--text-muted);margin-bottom:1rem;">
                    Order ID: #MWA<?= sprintf('%04d', $latest['id']) ?>
                </div>

                <!-- Progress bar tracker: 3 steps -->
                <div class="rt-progress-track">
                    <div class="rt-prog-step done">
                        <div class="rt-prog-dot done"><i class="bi bi-check-lg"></i></div>
                        <div class="rt-prog-line done"></div>
                    </div>
                    <div class="rt-prog-step done">
                        <div class="rt-prog-dot done"><i class="bi bi-check-lg"></i></div>
                        <div class="rt-prog-line done"></div>
                    </div>
                    <div class="rt-prog-step">
                        <div class="rt-prog-dot"></div>
                    </div>
                </div>
                <div class="rt-prog-labels">
                    <span>Accepted</span>
                    <span>Picked Up</span>
                    <span>Delivered</span>
                </div>

                <div class="rt-delivery-info">
                    <div>
                        <div style="font-size:0.72rem;color:var(--text-muted);">Return Scheduled</div>
                        <div style="font-size:0.82rem;font-weight:600;color:var(--text-heading);">
                            <?= date('D, M jS Y', strtotime($latest['created_at']) + 518400) ?>
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:0.72rem;color:var(--text-muted);">Refund Amount</div>
                        <div style="font-size:1rem;font-weight:800;color:var(--text-heading);">
                            ₱<?= number_format($latest['quantity'] * ($latest['total_price'] / max(1,$latest['sale_qty'])), 2) ?>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div style="text-align:center;padding:2rem 0;color:var(--text-muted);font-size:0.83rem;">
                    No return orders yet.
                </div>
                <?php endif; ?>

                <a href="<?= base_url('returns/create') ?>" class="btn-create-order" style="width:100%;justify-content:center;margin-top:1rem;">
                    <i class="bi bi-plus"></i> New Return
                </a>
            </div>
        </div>

        <!-- Reason breakdown chart -->
        <div class="card" style="margin-top:1rem;">
            <div class="card-header">
                <span class="card-title">Return Reasons</span>
                <span style="font-size:0.72rem;color:var(--text-muted);"><?= count($reasonBreakdown) ?> types</span>
            </div>
            <div style="padding:1rem 1.25rem 0.5rem;">
                <canvas id="reasonBarChart" height="160"></canvas>
            </div>
            <div style="padding:0.5rem 1.25rem 1rem;">
                <?php foreach ($reasonBreakdown as $i => $rb): ?>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.4rem;">
                    <div style="display:flex;align-items:center;gap:0.5rem;font-size:0.75rem;color:var(--text-body);">
                        <span style="width:8px;height:8px;border-radius:2px;background:<?= $reasonColors[$i % count($reasonColors)] ?>;display:inline-block;flex-shrink:0;"></span>
                        <?= esc($rb['reason']) ?>
                    </div>
                    <span style="font-size:0.75rem;font-weight:700;color:var(--text-heading);"><?= $rb['cnt'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Quick stats mini cards -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;margin-top:1rem;">
            <div class="sl-mini-card">
                <div class="sl-mini-label">This Month</div>
                <div class="sl-mini-value"><?= $monthReturns ?></div>
                <div class="sl-mini-change up"><i class="bi bi-calendar-month"></i> returns</div>
            </div>
            <div class="sl-mini-card">
                <div class="sl-mini-label">Today</div>
                <div class="sl-mini-value"><?= $todayReturns ?></div>
                <div class="sl-mini-change <?= $todayReturns > 0 ? 'down' : 'up' ?>">
                    <i class="bi bi-calendar-day"></i> returns
                </div>
            </div>
        </div>

    </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
Chart.defaults.color = '#999';

/* ── Return sparkline (dark stat card) ── */
new Chart(document.getElementById('returnSparkline'), {
    type: 'line',
    data: {
        labels: <?= $returnsChartLabels ?>,
        datasets: [{ data: <?= $returnsChartData ?>, borderColor: 'rgba(255,255,255,0.6)', borderWidth: 2, pointRadius: 0, fill: true, backgroundColor: 'rgba(255,255,255,0.05)', tension: 0.45 }]
    },
    options: { animation: false, plugins: { legend: { display: false }, tooltip: { enabled: false } }, scales: { x: { display: false }, y: { display: false } }, responsive: true, maintainAspectRatio: false }
});

/* ── Top reason donut (stat card) ── */
new Chart(document.getElementById('reasonDonut'), {
    type: 'doughnut',
    data: {
        labels: <?= $reasonLabels ?: '["No data"]' ?>,
        datasets: [{ data: <?= $reasonCounts ?: '[1]' ?>, backgroundColor: ['#f0481c','#1a1a1a','#22c55e','#f59e0b','#6366f1','#ec4899'], borderWidth: 0, hoverOffset: 3 }]
    },
    options: { cutout: '62%', plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1a1a1a', cornerRadius: 8, bodyFont: { size: 11 } } }, responsive: true, maintainAspectRatio: false }
});

/* ── Reason bar chart (sidebar) ── */
new Chart(document.getElementById('reasonBarChart'), {
    type: 'bar',
    data: {
        labels: <?= $reasonLabels ?: '["No data"]' ?>,
        datasets: [{ data: <?= $reasonCounts ?: '[0]' ?>, backgroundColor: ['#f0481c','#1a1a1a','#22c55e','#f59e0b','#6366f1','#ec4899'], borderRadius: 5, borderSkipped: false, barPercentage: 0.65 }]
    },
    options: {
        indexAxis: 'y',
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1a1a1a', cornerRadius: 8, bodyFont: { size: 11 }, callbacks: { label: i => ` ${i.parsed.x} return${i.parsed.x !== 1 ? 's' : ''}` } } },
        scales: { x: { grid: { display: false }, border: { display: false }, ticks: { font: { size: 10 } } }, y: { grid: { display: false }, border: { display: false }, ticks: { font: { size: 10 } } } }
    }
});

/* ── Live search & filter ── */
let currentFilter = 'all';

function filterReturns(query) {
    applyFilters(query, currentFilter);
}

function setFilter(btn, reason) {
    currentFilter = reason;
    document.querySelectorAll('#rtFilterPills .pill-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    applyFilters(document.getElementById('rtSearch').value, reason);
}

function applyFilters(query, reason) {
    const q   = (query || '').toLowerCase().trim();
    const cards = document.querySelectorAll('.rt-card');
    let visible = 0;

    cards.forEach(c => {
        const product  = c.dataset.product || '';
        const cardReason = c.dataset.reason || '';
        const id       = c.dataset.id || '';
        const matchQ   = !q || product.includes(q) || cardReason.includes(q) || id.includes(q);
        const matchR   = reason === 'all' || cardReason.includes(reason.toLowerCase());
        const show = matchQ && matchR;
        c.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    document.getElementById('rtCount').textContent = visible;
    document.getElementById('rtNoResults').style.display = visible === 0 ? 'flex' : 'none';
    document.getElementById('rtCardsGrid').style.display = visible === 0 ? 'none' : '';
}
</script>
<?= $this->endSection() ?>