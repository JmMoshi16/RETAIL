<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
// Derived stats
$salesCount   = $totalOrders ?? 0;
$revenueAmt   = $totalSales ?? 0;
$returnsCount = $totalReturns ?? 0;
$productsCount= $totalProducts ?? 0;

// Chart data as JSON for JS
$chartLabels   = json_encode(array_column($monthlyData ?? [], 'label'));
$chartSales    = json_encode(array_column($monthlyData ?? [], 'sales'));
$chartReturns  = json_encode(array_column($monthlyData ?? [], 'returns'));

// Category colours
$catColors = ['#f0481c','#1a1a1a','#b5b5b5','#d4d4d4'];
$catLabels = [];
$catValues = [];
if (!empty($categories)) {
    foreach ($categories as $i => $c) {
        $catLabels[] = ucfirst($c['category'] ?? 'Other');
        $catValues[] = (int)$c['cnt'];
    }
}
$catLabelsJson = json_encode($catLabels);
$catValuesJson = json_encode($catValues);
?>

<!-- ============================================================
     FULL-WIDTH WRAPPER: left main + right panel
     ============================================================ -->
<div style="display:flex;gap:1.5rem;align-items:flex-start;">

    <!-- ===================== LEFT / MAIN COLUMN ===================== -->
    <div style="flex:1;min-width:0;display:flex;flex-direction:column;gap:1.25rem;">

        <!-- Page title row -->
        <div class="page-header" style="margin-bottom:0;">
            <div>
                <div class="page-title">Retail Inventory</div>
                <div class="page-subtitle">Overview of your store performance</div>
            </div>
            <a href="<?= base_url('products/create') ?>" class="btn btn-dark">
                <i class="bi bi-plus"></i> Add Product
            </a>
        </div>

        <!-- ===== 3 STAT CARDS ===== -->
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;">

            <!-- Card 1: Total Orders — DARK -->
            <div class="stat-card stat-card-dark">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-label">Total Orders</div>
                        <div class="stat-card-value">₱<?= number_format($revenueAmt, 0) ?></div>
                        <div style="font-size:0.68rem;opacity:0.5;margin-top:0.15rem;">
                            <?= number_format($productsCount) ?> products in inventory
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;align-items:flex-end;gap:0.4rem;">
                        <i class="bi bi-sliders2" class="stat-options-icon" style="font-size:0.9rem;opacity:0.5;cursor:pointer;"></i>
                        <?php if ($salesCount > 0): ?>
                        <span class="stat-card-change" style="background:rgba(239,68,68,0.25);color:#fca5a5;">
                            <i class="bi bi-arrow-down-short"></i>
                            <?= $salesCount ?> orders
                        </span>
                        <?php else: ?>
                        <span class="stat-card-change"><i class="bi bi-dash"></i> no orders</span>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Sparkline -->
                <div class="stat-chart-area" style="margin-top:1.25rem;">
                    <canvas id="sparkDark" height="55"></canvas>
                </div>
                <div style="font-size:0.62rem;opacity:0.35;margin-top:0.5rem;display:flex;justify-content:space-between;">
                    <?php
                    $labels = array_column($monthlyData ?? [], 'label');
                    $show   = array_slice($labels, -5);
                    foreach ($show as $l) echo "<span>$l</span>";
                    ?>
                </div>
            </div>

            <!-- Card 2: Customers / Returns — ORANGE -->
            <div class="stat-card stat-card-orange">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-label" style="color:rgba(255,255,255,0.75);">Total Returns</div>
                        <div class="stat-card-value" style="color:#fff;"><?= number_format($returnsCount) ?></div>
                        <div style="font-size:0.68rem;color:rgba(255,255,255,0.55);margin-top:0.15rem;">
                            <?= number_format($lowStock) ?> variants low stock
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;align-items:flex-end;gap:0.4rem;">
                        <i class="bi bi-sliders2" style="font-size:0.9rem;color:rgba(255,255,255,0.4);cursor:pointer;"></i>
                        <span class="stat-card-change" style="background:rgba(255,255,255,0.25);color:#fff;">
                            <i class="bi bi-arrow-return-left"></i> processed
                        </span>
                    </div>
                </div>
                <!-- Split bar: sales vs returns ratio -->
                <?php
                $total = $salesCount + $returnsCount;
                $salesPct   = $total > 0 ? round($salesCount / $total * 100) : 80;
                $returnsPct = 100 - $salesPct;
                ?>
                <div class="split-bar-wrapper">
                    <div class="split-bar">
                        <div class="men" style="width:<?= $salesPct ?>%;"></div>
                        <div class="women" style="width:<?= $returnsPct ?>%;flex:1;"></div>
                    </div>
                    <div class="split-label" style="color:rgba(255,255,255,0.8);">
                        <div class="split-legend">
                            <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#fff;opacity:0.9;"></span>
                            <?= $salesPct ?>% Sales
                        </div>
                        <div class="split-legend">
                            <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:rgba(0,0,0,0.4);"></span>
                            <?= $returnsPct ?>% Returns
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Total Revenue — LIGHT -->
            <div class="stat-card stat-card-light">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-label" style="color:var(--text-muted);">Total Revenue</div>
                        <div class="stat-card-value" style="color:var(--text-heading);">₱<?= number_format($revenueAmt, 0) ?></div>
                        <div style="font-size:0.68rem;color:var(--text-muted);margin-top:0.15rem;">
                            all-time gross sales
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;align-items:flex-end;gap:0.4rem;">
                        <i class="bi bi-sliders2" style="font-size:0.9rem;color:var(--text-muted);cursor:pointer;"></i>
                        <span style="display:inline-flex;align-items:center;gap:0.2rem;font-size:0.7rem;font-weight:600;color:var(--success);background:#dcfce7;padding:0.15rem 0.5rem;border-radius:999px;">
                            <i class="bi bi-arrow-up-short"></i> growing
                        </span>
                    </div>
                </div>
                <!-- Mini heatmap-style grid -->
                <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:3px;margin-top:1.25rem;">
                    <?php
                    $weeks = $monthlyData ?? [];
                    $maxVal = max(array_column($weeks, 'sales') ?: [1]);
                    for ($d = 0; $d < 28; $d++):
                        $v = isset($weeks[$d % count($weeks)]) ? $weeks[$d % count($weeks)]['sales'] : 0;
                        $op = $maxVal > 0 ? max(0.08, min(0.9, $v / $maxVal)) : 0.08;
                    ?>
                    <div style="height:10px;border-radius:2px;background:rgba(26,26,26,<?= number_format($op,2) ?>);"></div>
                    <?php endfor; ?>
                </div>
                <div style="display:flex;justify-content:space-between;margin-top:0.5rem;">
                    <span style="font-size:0.62rem;color:var(--text-muted);">Mon</span>
                    <span style="font-size:0.62rem;color:var(--text-muted);">Sun</span>
                </div>
            </div>
        </div>

        <!-- ===== TOTAL ORDERS BAR CHART ===== -->
        <div class="card" style="border-radius:16px;">
            <div class="card-header">
                <span class="card-title">Total Orders</span>
                <div style="display:flex;align-items:center;gap:1rem;">
                    <div style="display:flex;align-items:center;gap:0.9rem;font-size:0.72rem;color:var(--text-muted);">
                        <span style="display:flex;align-items:center;gap:0.3rem;">
                            <span style="width:10px;height:10px;border-radius:2px;background:#e5e7eb;display:inline-block;"></span>Income
                        </span>
                        <span style="display:flex;align-items:center;gap:0.3rem;">
                            <span style="width:10px;height:10px;border-radius:2px;background:var(--accent-dark);display:inline-block;"></span>Profit
                        </span>
                    </div>
                    <i class="bi bi-sliders2" style="font-size:0.85rem;color:var(--text-muted);cursor:pointer;"></i>
                </div>
            </div>
            <div style="padding:1.25rem 1.5rem 1rem;">
                <canvas id="ordersChart" height="130"></canvas>
            </div>
        </div>

        <!-- ===== PRODUCT SALES TABLE ===== -->
        <div class="card" style="border-radius:16px;">
            <div class="card-header">
                <span class="card-title">Product sales</span>
                <a href="<?= base_url('products') ?>" style="font-size:0.8rem;color:var(--text-muted);text-decoration:none;">
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
            <div class="table-wrapper">
                <table class="smro-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Stock</th>
                            <th>Old price</th>
                            <th>Sale</th>
                            <th>New price</th>
                            <th>Items sold</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($productSales)): ?>
                        <tr>
                            <td colspan="6" style="text-align:center;padding:3rem;color:var(--text-muted);">
                                <i class="bi bi-box-seam" style="font-size:1.75rem;display:block;margin-bottom:0.75rem;opacity:0.3;"></i>
                                No sales data yet
                            </td>
                        </tr>
                        <?php else: foreach ($productSales as $ps):
                            $oldPrice = (float)($ps['base_price'] ?? 0);
                            $newPrice = (float)($ps['new_price'] ?? $oldPrice);
                            $salePct  = $oldPrice > 0 && $newPrice < $oldPrice
                                        ? round(($oldPrice - $newPrice) / $oldPrice * 100)
                                        : 0;
                        ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:0.75rem;">
                                    <?php if (!empty($ps['image'])): ?>
                                        <img src="<?= base_url('uploads/products/' . esc($ps['image'])) ?>"
                                             class="product-thumb" alt="">
                                    <?php else: ?>
                                        <div class="product-thumb"><i class="bi bi-image"></i></div>
                                    <?php endif; ?>
                                    <span style="font-weight:600;color:var(--text-heading);"><?= esc($ps['product_name'] ?? '—') ?></span>
                                </div>
                            </td>
                            <td style="font-weight:500;"><?= number_format((int)($ps['stock'] ?? 0)) ?></td>
                            <td style="color:var(--text-muted);">₱<?= number_format($oldPrice, 2) ?></td>
                            <td>
                                <?php if ($salePct > 0): ?>
                                    <span class="sale-pct"><?= $salePct ?>%</span>
                                <?php else: ?>
                                    <span style="color:var(--text-muted);font-size:0.75rem;">—</span>
                                <?php endif; ?>
                            </td>
                            <td style="font-weight:600;color:var(--text-heading);">₱<?= number_format($newPrice, 2) ?></td>
                            <td style="font-weight:600;color:var(--text-heading);"><?= number_format((int)($ps['items_sold'] ?? 0)) ?></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div><!-- /left column -->

    <!-- ===================== RIGHT PANEL ===================== -->
    <div style="width:280px;flex-shrink:0;display:flex;flex-direction:column;gap:1.25rem;">

        <!-- TOP CATEGORIES -->
        <div class="card" style="border-radius:16px;">
            <div class="card-header">
                <span class="card-title" style="font-size:0.88rem;">Top categories</span>
                <i class="bi bi-arrow-up-right" style="font-size:0.8rem;color:var(--text-muted);cursor:pointer;"></i>
            </div>
            <div style="padding:1rem 1.25rem 0.5rem;">
                <canvas id="donutChart" height="160"></canvas>
            </div>
            <!-- Legend -->
            <div style="padding:0.5rem 1.25rem 1rem;display:flex;flex-wrap:wrap;gap:0.5rem 1rem;">
                <?php
                $legendColors = ['#f0481c','#1a1a1a','#b5b5b5','#d4d4d4'];
                foreach ($catLabels as $i => $lbl):
                    $col = $legendColors[$i] ?? '#ccc';
                ?>
                <span style="display:flex;align-items:center;gap:0.3rem;font-size:0.68rem;color:var(--text-muted);">
                    <span style="width:8px;height:8px;border-radius:50%;background:<?= $col ?>;display:inline-block;"></span>
                    <?= esc($lbl) ?>
                </span>
                <?php endforeach; ?>
            </div>
            <!-- Time filters -->
            <div style="padding:0.25rem 1.25rem 1rem;display:flex;gap:0.4rem;">
                <button class="pill-tab active" onclick="setDonutFilter(this,'all')">All time</button>
                <button class="pill-tab" onclick="setDonutFilter(this,'week')">Weekly</button>
                <button class="pill-tab" onclick="setDonutFilter(this,'month')">Monthly</button>
            </div>
        </div>

        <!-- SALES BY CATEGORY / STOCK ALERT -->
        <div class="card" style="border-radius:16px;">
            <div class="card-header">
                <span class="card-title" style="font-size:0.88rem;">Sales by country</span>
                <i class="bi bi-arrow-up-right" style="font-size:0.8rem;color:var(--text-muted);cursor:pointer;"></i>
            </div>
            <!-- Country bar chart (static decorative — real data below) -->
            <div style="padding:1rem 1.25rem 0.5rem;">
                <canvas id="countryChart" height="120"></canvas>
            </div>
            <!-- Time filters -->
            <div style="padding:0.25rem 1.25rem 0.75rem;display:flex;gap:0.4rem;">
                <button class="pill-tab active" onclick="setCountryFilter(this,'all')">All time</button>
                <button class="pill-tab" onclick="setCountryFilter(this,'week')">Weekly</button>
                <button class="pill-tab" onclick="setCountryFilter(this,'month')">Monthly</button>
            </div>
            <!-- Export button -->
            <div style="padding:0.25rem 1.25rem 1.25rem;">
                <a href="<?= base_url('sales') ?>" class="btn btn-dark" style="width:100%;justify-content:center;font-size:0.78rem;padding:0.6rem;">
                    <i class="bi bi-download"></i> Export statistics
                </a>
            </div>
        </div>

    </div><!-- /right panel -->

</div><!-- /flex wrapper -->

<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// ============================================================
// Chart defaults
// ============================================================
Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
Chart.defaults.color = '#999';

const salesData   = <?= $chartSales ?>;
const returnsData = <?= $chartReturns ?>;
const labels      = <?= $chartLabels ?>;

// ============================================================
// 1. Sparkline (dark card)
// ============================================================
new Chart(document.getElementById('sparkDark'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            data: salesData,
            borderColor: 'rgba(255,255,255,0.6)',
            borderWidth: 2,
            pointRadius: 0,
            fill: true,
            backgroundColor: 'rgba(255,255,255,0.05)',
            tension: 0.45,
        }]
    },
    options: {
        animation: false,
        plugins: { legend: { display: false }, tooltip: { enabled: false } },
        scales: { x: { display: false }, y: { display: false } },
        responsive: true,
        maintainAspectRatio: false,
    }
});

// ============================================================
// 2. Total Orders bar chart
// ============================================================
(function() {
    const maxSale = Math.max(...salesData, 1);

    new Chart(document.getElementById('ordersChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Income',
                    data: salesData,
                    backgroundColor: '#e5e7eb',
                    borderRadius: 4,
                    borderSkipped: false,
                    barPercentage: 0.55,
                    categoryPercentage: 0.6,
                    order: 2,
                },
                {
                    label: 'Profit',
                    data: returnsData.map((v, i) => salesData[i] - v),
                    backgroundColor: function(ctx) {
                        // Highlight the bar with most sales
                        const maxIdx = salesData.indexOf(Math.max(...salesData));
                        return ctx.dataIndex === maxIdx ? '#f0481c' : '#1a1a1a';
                    },
                    borderRadius: 4,
                    borderSkipped: false,
                    barPercentage: 0.55,
                    categoryPercentage: 0.6,
                    order: 1,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1a1a1a',
                    titleFont: { size: 11, weight: '600' },
                    bodyFont: { size: 11 },
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        title: (items) => items[0].label,
                        label: (item) => {
                            const label = item.dataset.label;
                            const val = item.parsed.y;
                            return ` ${label}: ₱${val.toLocaleString('en-PH', {minimumFractionDigits:0})}`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    stacked: false,
                    grid: { display: false },
                    border: { display: false },
                    ticks: { font: { size: 10 } }
                },
                y: {
                    stacked: false,
                    grid: { color: '#f0f0f0', drawBorder: false },
                    border: { display: false, dash: [3, 3] },
                    ticks: {
                        font: { size: 10 },
                        callback: (v) => v === 0 ? '₱0' : '₱' + (v >= 1000 ? (v/1000).toFixed(1)+'k' : v)
                    }
                }
            }
        }
    });
})();

// ============================================================
// 3. Donut Chart (Top Categories)
// ============================================================
const catLabels = <?= $catLabelsJson ?: '["T-Shirts","Hoodies","Jeans","Jackets"]' ?>;
const catValues = <?= $catValuesJson ?: '[35,20,12,10]' ?>;
const catColors = ['#f0481c','#1a1a1a','#b5b5b5','#d4d4d4'];

const donutChart = new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: catLabels.length ? catLabels : ['No data'],
        datasets: [{
            data: catValues.length ? catValues : [1],
            backgroundColor: catColors,
            borderWidth: 0,
            hoverOffset: 4,
        }]
    },
    options: {
        cutout: '65%',
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1a1a1a',
                titleFont: { size: 11 },
                bodyFont: { size: 11 },
                cornerRadius: 8,
                callbacks: {
                    label: (item) => ` ${item.label}: ${item.parsed} products`
                }
            }
        },
        responsive: true,
        maintainAspectRatio: false,
    }
});

function setDonutFilter(el, filter) {
    document.querySelectorAll('#donutChart').forEach(() => {});
    el.closest('div').querySelectorAll('.pill-tab').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
}

// ============================================================
// 4. Country / Category bar chart (right panel)
// ============================================================
const countryLabels = catLabels.length ? catLabels.slice(0, 5) : ['Tops','Bottoms','Outer','Acc.','Bags'];
const countryValues = catValues.length ? catValues.slice(0, 5) : [25, 22, 20, 18, 15];

const countryChart = new Chart(document.getElementById('countryChart'), {
    type: 'bar',
    data: {
        labels: countryLabels,
        datasets: [{
            data: countryValues,
            backgroundColor: '#1a1a1a',
            borderRadius: 4,
            borderSkipped: false,
            barPercentage: 0.6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1a1a1a',
                bodyFont: { size: 11 },
                cornerRadius: 8,
            }
        },
        scales: {
            x: {
                grid: { display: false },
                border: { display: false },
                ticks: { font: { size: 10 } }
            },
            y: {
                grid: { color: '#f0f0f0' },
                border: { display: false },
                ticks: { font: { size: 10 } }
            }
        }
    }
});

function setCountryFilter(el, filter) {
    el.closest('div').querySelectorAll('.pill-tab').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
}
</script>
<?= $this->endSection() ?>
