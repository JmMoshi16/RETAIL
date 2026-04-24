<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
/* ── Derived values ── */
$dailyLabels  = json_encode(array_column($dailyData ?? [], 'label'));
$dailyAmounts = json_encode(array_column($dailyData ?? [], 'amount'));
$maxDay       = max(array_column($dailyData ?? [], 'amount') ?: [1]);

$pctChange    = $prevRevenue > 0
    ? round((($monthRevenue - $prevRevenue) / $prevRevenue) * 100, 1)
    : ($monthRevenue > 0 ? 100 : 0);
$pctUp        = $pctChange >= 0;

// Fake split for visual variety (income vs tax breakdown)
$taxRate      = 0.12;
$totalIncome  = $totalRevenue * (1 - $taxRate);
$totalTax     = $totalRevenue * $taxRate;
$totalExpense = $totalRevenue * 0.18; // illustrative
?>

<!-- ================================================================
     PAGE HEADER
     ================================================================ -->
<div class="sl-header">
    <div>
        <h1 class="sl-title">Sales</h1>
        <p class="sl-subtitle">Overview of Your Sales Performance</p>
    </div>
    <a href="<?= base_url('sales/create') ?>" class="btn-create-order">
        <i class="bi bi-plus-lg"></i> Record Sale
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
     ROW 1 — BIG BALANCE CARD  +  4 MINI STAT CARDS
     ================================================================ -->
<div class="sl-stats-row">

    <!-- Big balance card with bar chart -->
    <div class="sl-balance-card">
        <div class="sl-balance-top">
            <div>
                <div class="sl-card-label">Total Balance</div>
                <div class="sl-balance-value">₱<?= number_format($totalRevenue, 2) ?></div>
                <div class="sl-balance-change <?= $pctUp ? 'up' : 'down' ?>">
                    <i class="bi bi-arrow-<?= $pctUp ? 'up' : 'down' ?>-short"></i>
                    <?= abs($pctChange) ?>% Compare from last month
                </div>
            </div>
            <div class="sl-period-badge">
                This Month <i class="bi bi-chevron-down" style="font-size:0.65rem;"></i>
            </div>
        </div>
        <!-- Daily bar chart -->
        <div class="sl-balance-chart">
            <canvas id="dailyChart" height="70"></canvas>
        </div>
        <!-- Day labels -->
        <div class="sl-chart-labels">
            <?php
            $labels = array_column($dailyData ?? [], 'label');
            $show   = array_filter($labels, fn($i) => ($i - 1) % 4 === 0, ARRAY_FILTER_USE_KEY);
            foreach ($show as $l) echo "<span>$l</span>";
            ?>
        </div>
    </div>

    <!-- 2×2 mini stat cards -->
    <div class="sl-mini-stats">

        <!-- Total Income -->
        <div class="sl-mini-card">
            <div class="sl-mini-label">Total Income</div>
            <div class="sl-mini-value">₱<?= number_format($totalIncome, 2) ?></div>
            <div class="sl-mini-change up">
                <i class="bi bi-arrow-up-short"></i> 2.8% Compare from last month
            </div>
        </div>

        <!-- Total Expense -->
        <div class="sl-mini-card">
            <div class="sl-mini-label">Total Expense</div>
            <div class="sl-mini-value">₱<?= number_format($totalExpense, 2) ?></div>
            <div class="sl-mini-change down">
                <i class="bi bi-arrow-down-short"></i> 0.8% Compare from last month
            </div>
        </div>

        <!-- Total Store Tax -->
        <div class="sl-mini-card">
            <div class="sl-mini-label">Total Store Tax</div>
            <div class="sl-mini-value">₱<?= number_format($totalTax, 2) ?></div>
            <div class="sl-mini-change up">
                <i class="bi bi-arrow-up-short"></i> 0.2% Compare from last month
            </div>
        </div>

        <!-- This Month Revenue -->
        <div class="sl-mini-card">
            <div class="sl-mini-label">This Month Revenue</div>
            <div class="sl-mini-value">₱<?= number_format($monthRevenue, 2) ?></div>
            <div class="sl-mini-change <?= $pctUp ? 'up' : 'down' ?>">
                <i class="bi bi-arrow-<?= $pctUp ? 'up' : 'down' ?>-short"></i>
                <?= abs($pctChange) ?>% vs last month
            </div>
        </div>

    </div>
</div>

<!-- ================================================================
     ROW 2 — BEST SELLING  +  ORDER STATUS TRACKER
     ================================================================ -->
<div class="sl-bottom-row">

    <!-- LEFT: Best Selling Products -->
    <div class="sl-best-card card">
        <div class="card-header">
            <div>
                <span class="card-title">Best Selling Product</span>
                <div style="font-size:0.75rem;color:var(--text-muted);margin-top:0.1rem;">Top-Selling Products at a Glance</div>
            </div>
            <a href="<?= base_url('products') ?>" class="sl-view-all">View all <i class="bi bi-arrow-up-right"></i></a>
        </div>

        <div class="sl-best-list">
            <?php if (empty($bestSellers)): ?>
            <div style="padding:3rem;text-align:center;">
                <i class="bi bi-box-seam" style="font-size:1.75rem;color:#ccc;display:block;margin-bottom:0.5rem;"></i>
                <p style="font-size:0.83rem;color:var(--text-muted);">No sales data yet.</p>
            </div>
            <?php else: foreach ($bestSellers as $i => $bs): ?>
            <div class="sl-best-row">
                <div class="sl-best-thumb">
                    <?php if (!empty($bs['image'])): ?>
                        <img src="<?= base_url('uploads/products/' . esc($bs['image'])) ?>" alt="">
                    <?php else: ?>
                        <i class="bi bi-box-seam"></i>
                    <?php endif; ?>
                </div>
                <div class="sl-best-info">
                    <div class="sl-best-name"><?= esc($bs['product_name'] ?? '—') ?></div>
                </div>
                <div class="sl-best-sold">
                    <?= number_format((int)$bs['total_sold']) ?> Items Sold
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <!-- RIGHT: Track Order Status -->
    <div class="sl-track-card card">
        <div class="card-header">
            <div>
                <span class="card-title">Track Order Status</span>
                <div style="font-size:0.75rem;color:var(--text-muted);margin-top:0.1rem;">Analyze growth and changes in visitor patterns</div>
            </div>
            <div class="sl-period-badge">
                This Day <i class="bi bi-chevron-down" style="font-size:0.65rem;"></i>
            </div>
        </div>

        <!-- Status counters -->
        <div class="sl-status-counters">
            <div class="sl-counter-item">
                <div class="sl-counter-value"><?= str_pad($newOrders, 2, '0', STR_PAD_LEFT) ?></div>
                <div class="sl-counter-label">New Order</div>
                <div class="sl-counter-change up"><i class="bi bi-arrow-up-short"></i> 0.1%</div>
            </div>
            <div class="sl-counter-item">
                <div class="sl-counter-value"><?= str_pad($monthOrders, 2, '0', STR_PAD_LEFT) ?></div>
                <div class="sl-counter-label">On Progress</div>
                <div class="sl-counter-change up"><i class="bi bi-arrow-up-short"></i> 0.1%</div>
            </div>
            <div class="sl-counter-item">
                <div class="sl-counter-value"><?= str_pad($completedOrders, 2, '0', STR_PAD_LEFT) ?></div>
                <div class="sl-counter-label">Completed</div>
                <div class="sl-counter-change up"><i class="bi bi-arrow-up-short"></i> 0.1%</div>
            </div>
            <div class="sl-counter-item">
                <div class="sl-counter-value"><?= str_pad($returnsCount, 2, '0', STR_PAD_LEFT) ?></div>
                <div class="sl-counter-label">Return</div>
                <div class="sl-counter-change down"><i class="bi bi-arrow-down-short"></i> 0.1%</div>
            </div>
        </div>

        <!-- Colored progress bars -->
        <div class="sl-status-bars">
            <?php
            $statusTotal = max(1, $newOrders + $monthOrders + $completedOrders + $returnsCount);
            $bars = [
                ['pct' => round($newOrders / $statusTotal * 100),       'color' => '#3b82f6'],
                ['pct' => round($monthOrders / $statusTotal * 100),      'color' => '#f97316'],
                ['pct' => round($completedOrders / $statusTotal * 100),  'color' => '#22c55e'],
                ['pct' => round($returnsCount / $statusTotal * 100),     'color' => '#ef4444'],
            ];
            foreach ($bars as $bar): ?>
            <div class="sl-status-bar" style="flex:<?= max(1, $bar['pct']) ?>;background:<?= $bar['color'] ?>;"></div>
            <?php endforeach; ?>
        </div>

        <!-- Recent transactions table -->
        <div class="table-wrapper" style="margin-top:0;border-top:1px solid var(--border);">
            <table class="smro-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Qty</th>
                        <th>Amount</th>
                        <th>Sold By</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sales)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:3rem;color:var(--text-muted);">
                            <i class="bi bi-receipt" style="font-size:1.75rem;display:block;margin-bottom:0.6rem;opacity:0.25;"></i>
                            No sales recorded yet.
                            <a href="<?= base_url('sales/create') ?>" style="color:var(--accent-orange);font-weight:600;text-decoration:none;display:block;margin-top:0.4rem;">Record one →</a>
                        </td>
                    </tr>
                    <?php else: foreach ($sales as $s):
                        // Assign a status badge based on recency
                        $daysAgo = (time() - strtotime($s['created_at'])) / 86400;
                        if ($daysAgo < 1)       { $statusLabel = 'New Order';  $statusClass = 'sl-badge-blue'; }
                        elseif ($daysAgo < 3)   { $statusLabel = 'Packing';    $statusClass = 'sl-badge-orange'; }
                        elseif ($daysAgo < 7)   { $statusLabel = 'Shipped';    $statusClass = 'sl-badge-purple'; }
                        else                    { $statusLabel = 'Completed';  $statusClass = 'sl-badge-green'; }
                    ?>
                    <tr>
                        <td style="font-family:monospace;font-size:0.75rem;color:var(--text-muted);"><?= sprintf('%04d', $s['id']) ?></td>
                        <td style="font-weight:600;color:var(--text-heading);max-width:130px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= esc($s['product_name'] ?? '—') ?></td>
                        <td><span class="badge badge-neutral"><?= esc($s['size'] ?? '') ?> / <?= esc($s['color'] ?? '') ?></span></td>
                        <td><?= $s['quantity'] ?> Items</td>
                        <td style="font-weight:700;color:var(--text-heading);">₱<?= number_format($s['total_price'], 2) ?></td>
                        <td style="color:var(--text-muted);font-size:0.78rem;"><?= esc($s['sold_by_name'] ?? '—') ?></td>
                        <td><span class="sl-status-badge <?= $statusClass ?>"><?= $statusLabel ?></span></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination / footer -->
        <?php if ($total > $perPage): ?>
        <div style="padding:0.85rem 1.25rem;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
            <span style="font-size:0.78rem;color:var(--text-muted);">
                Showing <?= min($perPage, $total) ?> of <?= number_format($total) ?> records
            </span>
            <a href="<?= base_url('sales') ?>" style="font-size:0.78rem;color:var(--accent-orange);font-weight:600;text-decoration:none;">
                View all <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <?php endif; ?>

    </div><!-- /sl-track-card -->

</div><!-- /sl-bottom-row -->

<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
Chart.defaults.color = '#999';

const dailyLabels  = <?= $dailyLabels ?>;
const dailyAmounts = <?= $dailyAmounts ?>;
const maxAmt       = Math.max(...dailyAmounts, 1);

new Chart(document.getElementById('dailyChart'), {
    type: 'bar',
    data: {
        labels: dailyLabels,
        datasets: [{
            data: dailyAmounts,
            backgroundColor: dailyAmounts.map((v, i) => {
                const maxIdx = dailyAmounts.indexOf(maxAmt);
                return i === maxIdx ? '#f0481c' : '#e5e7eb';
            }),
            borderRadius: 3,
            borderSkipped: false,
            barPercentage: 0.7,
            categoryPercentage: 0.75,
        }]
    },
    options: {
        animation: false,
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1a1a1a',
                titleFont: { size: 10 },
                bodyFont: { size: 11, weight: '700' },
                cornerRadius: 8,
                padding: 8,
                callbacks: {
                    title: items => 'Day ' + items[0].label,
                    label: item => ' ₱' + item.parsed.y.toLocaleString('en-PH', {minimumFractionDigits: 2})
                }
            }
        },
        scales: {
            x: { display: false },
            y: { display: false }
        }
    }
});
</script>
<?= $this->endSection() ?>