<?php
$role        = session('user')['role'] ?? 'guest';
$segment     = service('uri')->getSegment(1);
$subsegment  = service('uri')->getSegment(2);
$userName    = session('user')['fullname'] ?? 'User';
$userInitial = strtoupper(substr($userName, 0, 1));
$storeName   = 'ThreadHub';
$storeSub    = 'store.threadhub.com';

try {
    $db         = \Config\Database::connect();
    $lowStock   = $db->table('product_variants')->where('stock <', 5)->countAllResults();
    $todaySales = $db->table('sales')->where('DATE(created_at)', date('Y-m-d'))->countAllResults();
    $pendingRet = $db->table('returns')->where('DATE(created_at)', date('Y-m-d'))->countAllResults();
} catch (\Throwable $e) {
    $lowStock = $todaySales = $pendingRet = 0;
}

$isDash     = in_array($segment, ['dashboard', 'staff']);
$isProducts = $segment === 'products';
$isSales    = $segment === 'sales';
$isReturns  = $segment === 'returns';
$isRoles    = ($segment === 'admin' && $subsegment === 'roles');
$isUsers    = ($segment === 'admin' && $subsegment === 'users');
$isProfile  = $segment === 'profile';
$dashUrl    = base_url($role === 'staff' ? 'staff/dashboard' : 'dashboard');
?>

<!-- ═══════════════════════════════════════════════════
     DUAL-PANEL HOVER SIDEBAR
     • Rail  (56 px, always visible)
     • Panel (210 px, slides in on hover / pin)
═══════════════════════════════════════════════════ -->
<div class="sb-shell" id="sbShell">

    <!-- ── ICON RAIL ── -->
    <div class="sb-rail" id="sbRail">
        <div class="sb-rail-top">

            <!-- Logo -->
            <div class="sb-rail-logo" title="ThreadHub">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M3 7C3 5.343 4.343 4 6 4h12c1.657 0 3 1.343 3 3v10c0 1.657-1.343 3-3 3H6c-1.657 0-3-1.343-3-3V7z" stroke="white" stroke-width="1.7"/>
                    <path d="M8 12h8M12 8v8" stroke="white" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
            </div>

            <!-- Dashboard — FIRST -->
            <button class="sb-rail-icon <?= $isDash     ? 'active' : '' ?>" onclick="location.href='<?= $dashUrl ?>'" title="Dashboard">
                <i class="bi bi-squares-fill"></i>
            </button>
            <button class="sb-rail-icon <?= $isProducts ? 'active' : '' ?>" onclick="location.href='<?= base_url('products') ?>'" title="Products">
                <i class="bi bi-bag-heart"></i>
            </button>
            <button class="sb-rail-icon <?= $isSales    ? 'active' : '' ?>" onclick="location.href='<?= base_url('sales') ?>'" title="Analytics">
                <i class="bi bi-bar-chart"></i>
            </button>
            <button class="sb-rail-icon <?= $isReturns  ? 'active' : '' ?>" onclick="location.href='<?= base_url('returns') ?>'" title="Returns">
                <i class="bi bi-arrow-return-left"></i>
            </button>

            <?php if ($role === 'superadmin'): ?>
            <div class="sb-rail-sep"></div>
            <button class="sb-rail-icon <?= $isRoles ? 'active' : '' ?>" onclick="location.href='<?= base_url('admin/roles') ?>'" title="Roles">
                <i class="bi bi-shield-lock"></i>
            </button>
            <button class="sb-rail-icon <?= $isUsers ? 'active' : '' ?>" onclick="location.href='<?= base_url('admin/users') ?>'" title="Team">
                <i class="bi bi-people"></i>
            </button>
            <?php endif; ?>

            <div class="sb-rail-sep"></div>
            <button class="sb-rail-icon <?= $isProfile ? 'active' : '' ?>" onclick="location.href='<?= base_url('profile') ?>'" title="My Profile">
                <i class="bi bi-person-circle"></i>
            </button>
        </div>

        <div class="sb-rail-bottom">
            <!-- Pin / unpin expanded panel -->
            <button class="sb-rail-icon sb-pin-btn" id="sbPinBtn" onclick="sbTogglePin()" title="Pin sidebar">
                <i class="bi bi-layout-sidebar" id="sbPinIcon"></i>
            </button>
            <button class="sb-rail-icon" onclick="sbToggleDark()" title="Toggle theme">
                <i class="bi bi-circle-half"></i>
            </button>
            <button class="sb-rail-icon sb-rail-danger" onclick="location.href='<?= base_url('logout') ?>'" title="Sign Out">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </div>
    </div>

    <!-- ── EXPANDED PANEL (hover-reveal) ── -->
    <div class="sb-panel" id="sbPanel">

        <!-- Header -->
        <div class="sb-panel-header">
            <div class="sb-panel-logo">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none">
                    <path d="M3 7C3 5.343 4.343 4 6 4h12c1.657 0 3 1.343 3 3v10c0 1.657-1.343 3-3 3H6c-1.657 0-3-1.343-3-3V7z" stroke="white" stroke-width="1.8"/>
                    <path d="M8 12h8M12 8v8" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="sb-panel-brand">
                <div class="sb-panel-brand-name"><?= esc($storeName) ?></div>
                <div class="sb-panel-brand-sub"><?= esc($storeSub) ?></div>
            </div>
            <button class="sb-panel-chevron" onclick="sbToggleDark()" title="Toggle theme">
                <i class="bi bi-circle-half"></i>
            </button>
        </div>

        <!-- Switch row -->
        <button class="sb-switch-btn" onclick="sbTogglePin()">
            <i class="bi bi-pin-angle" id="sbSwitchIcon"></i>
            <span id="sbSwitchLabel">Pin sidebar</span>
        </button>

        <!-- Nav -->
        <nav class="sb-nav">

            <?php if (in_array($role, ['superadmin', 'manager'])): ?>

            <!-- ① Dashboard — always first -->
            <a href="<?= $dashUrl ?>" class="sb-item <?= $isDash ? 'active' : '' ?>">
                <i class="bi bi-squares<?= $isDash ? '-fill' : '' ?>"></i>
                <span>Dashboard</span>
            </a>

            <!-- ② Products -->
            <a href="<?= base_url('products') ?>" class="sb-item <?= $isProducts ? 'active' : '' ?>">
                <i class="bi bi-bag-heart<?= $isProducts ? '-fill' : '' ?>"></i>
                <span>Products</span>
                <?php if ($lowStock > 0): ?>
                <span class="sb-badge sb-badge-warn"><?= $lowStock ?></span>
                <?php endif; ?>
            </a>

            <!-- ③ Analytics -->
            <a href="<?= base_url('sales') ?>" class="sb-item <?= $isSales ? 'active' : '' ?>">
                <i class="bi bi-bar-chart<?= $isSales ? '-fill' : '' ?>"></i>
                <span>Analytics</span>
                <?php if ($todaySales > 0): ?>
                <span class="sb-badge"><?= $todaySales ?></span>
                <?php endif; ?>
            </a>

            <!-- ④ Transactions / Returns -->
            <a href="<?= base_url('returns') ?>" class="sb-item <?= $isReturns ? 'active' : '' ?>">
                <i class="bi bi-arrow-return-left"></i>
                <span>Transactions</span>
                <?php if ($pendingRet > 0): ?>
                <span class="sb-badge sb-badge-danger"><?= $pendingRet ?></span>
                <?php endif; ?>
            </a>

            <!-- ⑤ Orders -->
            <a href="<?= base_url('sales') ?>" class="sb-item">
                <i class="bi bi-receipt"></i>
                <span>Orders</span>
            </a>

            <!-- ⑥ Subscribers -->
            <a href="<?= base_url('admin/users') ?>" class="sb-item <?= $isUsers ? 'active' : '' ?>">
                <i class="bi bi-people<?= $isUsers ? '-fill' : '' ?>"></i>
                <span>Subscribers</span>
            </a>

            <!-- ⑦ Payouts -->
            <a href="<?= base_url('dashboard') ?>" class="sb-item">
                <i class="bi bi-wallet2"></i>
                <span>Payouts</span>
            </a>

            <!-- ⑧ Posts (expandable) -->
            <div class="sb-group" id="sgPosts">
                <button class="sb-item sb-item-parent" onclick="sbGroup('sgPosts')">
                    <i class="bi bi-pencil-square"></i>
                    <span>Posts</span>
                    <span class="sb-group-right">
                        <button class="sb-icon-add" onclick="event.stopPropagation();location.href='<?= base_url('products/create') ?>'" title="Add">
                            <i class="bi bi-plus"></i>
                        </button>
                        <i class="bi bi-chevron-right sb-chevron"></i>
                    </span>
                </button>
                <div class="sb-children">
                    <a href="<?= base_url('products') ?>" class="sb-child">
                        Drafts <span class="sb-badge sb-badge-neutral">10</span>
                    </a>
                    <a href="<?= base_url('products') ?>" class="sb-child">
                        Scheduled <span class="sb-badge sb-badge-neutral">2</span>
                    </a>
                    <a href="<?= base_url('products') ?>" class="sb-child">
                        Published <span class="sb-badge sb-badge-dark">28</span>
                    </a>
                </div>
            </div>

            <!-- ⑨ Pages (expandable) -->
            <div class="sb-group" id="sgPages">
                <button class="sb-item sb-item-parent" onclick="sbGroup('sgPages')">
                    <i class="bi bi-display"></i>
                    <span>Pages</span>
                    <span class="sb-group-right">
                        <button class="sb-icon-add" onclick="event.stopPropagation();" title="Add"><i class="bi bi-plus"></i></button>
                        <i class="bi bi-chevron-right sb-chevron"></i>
                    </span>
                </button>
                <div class="sb-children">
                    <a href="<?= base_url('products/create') ?>" class="sb-child">Add New Page</a>
                    <a href="<?= base_url('products') ?>"        class="sb-child">All Pages</a>
                </div>
            </div>

            <?php if ($role === 'superadmin'): ?>
            <!-- ⑩ Performance -->
            <a href="<?= base_url('dashboard') ?>" class="sb-item <?= $isDash ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Performance</span>
            </a>

            <!-- ⑪ Team management -->
            <a href="<?= base_url('admin/users') ?>" class="sb-item <?= $isUsers ? 'active' : '' ?>">
                <i class="bi bi-person-gear"></i>
                <span>Team management</span>
            </a>

            <!-- ⑫ Customize -->
            <a href="<?= base_url('admin/roles') ?>" class="sb-item <?= $isRoles ? 'active' : '' ?>">
                <i class="bi bi-sliders"></i>
                <span>Customize</span>
            </a>
            <?php endif; ?>

            <?php else: ?>
            <!-- Staff: Dashboard only -->
            <a href="<?= base_url('staff/dashboard') ?>" class="sb-item <?= $isDash ? 'active' : '' ?>">
                <i class="bi bi-house-door<?= $isDash ? '-fill' : '' ?>"></i>
                <span>Dashboard</span>
            </a>
            <?php endif; ?>

        </nav>

        <!-- Bottom user card -->
        <div class="sb-user">
            <div class="sb-user-avatar">
                <?= $userInitial ?>
                <span class="sb-online-dot"></span>
            </div>
            <div class="sb-user-info">
                <div class="sb-user-name"><?= esc($userName) ?></div>
                <div class="sb-user-role"><?= esc($role) ?></div>
            </div>
            <div class="sb-user-btns">
                <a href="<?= base_url('profile') ?>" class="sb-user-btn" title="Profile">
                    <i class="bi bi-person-circle"></i>
                </a>
                <a href="<?= base_url('logout') ?>" class="sb-user-btn sb-user-btn-out" title="Sign Out">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>

    </div><!-- /sb-panel -->
</div><!-- /sb-shell -->

<style>
/* ═══════════════════════════════════════════
   HOVER-REVEAL SIDEBAR OVERRIDES
   Panel slides in on sb-shell hover or when
   .pinned class is set (via pin button).
═══════════════════════════════════════════ */

/* Default: panel hidden */
.sb-panel {
    position: absolute;
    left: 56px;
    top: 0;
    height: 100%;
    width: 210px;
    transform: translateX(-8px);
    opacity: 0;
    pointer-events: none;
    transition:
        transform 0.22s cubic-bezier(0.4,0,0.2,1),
        opacity   0.18s ease,
        box-shadow 0.22s ease;
    box-shadow: none;
    z-index: 200;
    border-left: none;
}

/* Reveal on hover OR when pinned */
.sb-shell:hover .sb-panel,
.sb-shell.pinned  .sb-panel {
    transform: translateX(0);
    opacity: 1;
    pointer-events: all;
    box-shadow: 4px 0 24px rgba(0,0,0,0.10);
}

/* When pinned, panel takes layout space (not overlaying) */
.sb-shell.pinned {
    width: 266px; /* 56 + 210 */
}
.sb-shell.pinned .sb-panel {
    position: relative;
    left: 0;
    height: auto;
    min-height: 100vh;
    box-shadow: none;
    border-right: 1px solid var(--sb-panel-border);
}

/* Keep rail always on top */
.sb-shell {
    position: relative;
    transition: width 0.22s cubic-bezier(0.4,0,0.2,1);
}
.sb-rail {
    position: relative;
    z-index: 201;
    flex-shrink: 0;
}

/* Pin button active state */
.sb-pin-btn.pinned-active { color: #fff !important; background: rgba(255,255,255,0.18) !important; }

/* Danger rail icon (sign out) */
.sb-rail-danger { color: rgba(239,68,68,0.65) !important; }
.sb-rail-danger:hover { color: #ef4444 !important; background: rgba(239,68,68,0.12) !important; }
</style>

<script>
/* ── Theme ── */
(function(){
    const dark = localStorage.getItem('sbDark') === 'true';
    if (dark) document.documentElement.setAttribute('data-theme','dark');
})();
function sbToggleDark(){
    const dark = document.documentElement.getAttribute('data-theme') === 'dark';
    document.documentElement.setAttribute('data-theme', dark ? 'light' : 'dark');
    localStorage.setItem('sbDark', String(!dark));
}

/* ── Pin / unpin panel ── */
function sbTogglePin(){
    const shell    = document.getElementById('sbShell');
    const pinBtn   = document.getElementById('sbPinBtn');
    const pinIcon  = document.getElementById('sbPinIcon');
    const swLabel  = document.getElementById('sbSwitchLabel');
    const swIcon   = document.getElementById('sbSwitchIcon');
    const pinned   = shell.classList.toggle('pinned');
    pinBtn.classList.toggle('pinned-active', pinned);
    pinIcon.className  = pinned ? 'bi bi-layout-sidebar-reverse' : 'bi bi-layout-sidebar';
    swIcon.className   = pinned ? 'bi bi-pin-angle-fill'          : 'bi bi-pin-angle';
    swLabel.textContent = pinned ? 'Unpin sidebar'                : 'Pin sidebar';
    localStorage.setItem('sbPinned', pinned);
}

/* Restore pin state on load */
(function(){
    if (localStorage.getItem('sbPinned') === 'true') {
        const shell = document.getElementById('sbShell');
        if (!shell) return;
        shell.classList.add('pinned');
        const pinBtn  = document.getElementById('sbPinBtn');
        const pinIcon = document.getElementById('sbPinIcon');
        const swLabel = document.getElementById('sbSwitchLabel');
        const swIcon  = document.getElementById('sbSwitchIcon');
        if (pinBtn)  pinBtn.classList.add('pinned-active');
        if (pinIcon) pinIcon.className = 'bi bi-layout-sidebar-reverse';
        if (swIcon)  swIcon.className  = 'bi bi-pin-angle-fill';
        if (swLabel) swLabel.textContent = 'Unpin sidebar';
    }
})();

/* ── Expandable group ── */
function sbGroup(id){
    const g = document.getElementById(id);
    if (g) g.classList.toggle('open');
}

/* ── Keyboard shortcut ── */
document.addEventListener('keydown', e => {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault();
        document.querySelector('.sb-search-input')?.focus();
    }
});
</script>