<?php $role = session('user')['role'] ?? 'user'; $lowStock = $lowStock ?? 0; ?>
<!-- ════════════════════════════════════════
     PREMIUM TOPBAR v3
════════════════════════════════════════ -->
<header class="topbar" id="mainTopbar">
    <!-- Left: Brand crumb -->
    <div class="topbar-left">
        <div class="topbar-brand-pill">
            <span class="topbar-brand-name">ThreadHub</span>
            <span class="topbar-brand-sep">/</span>
            <span class="topbar-brand-role"><?= esc(ucfirst($role)) ?></span>
        </div>
        <div class="topbar-date">
            <i class="bi bi-calendar3"></i>
            <?= date('l, M d Y') ?>
        </div>
    </div>

    <!-- Center: Global Search -->
    <div class="topbar-search-center" id="topbarSearchWrap">
        <button class="topbar-search-trigger" id="topbarSearchBtn" onclick="openTopbarSearch()" title="Search (Ctrl+K)">
            <i class="bi bi-search"></i>
            <span>Search anything…</span>
            <kbd>Ctrl K</kbd>
        </button>
        <!-- Expanded search overlay -->
        <div class="topbar-search-overlay" id="topbarSearchOverlay">
            <i class="bi bi-search topbar-search-overlay-icon"></i>
            <input type="text" id="topbarGlobalSearch" class="topbar-search-overlay-input"
                   placeholder="Search products, sales, users…"
                   oninput="handleGlobalSearch(this.value)">
            <button class="topbar-search-close" onclick="closeTopbarSearch()" title="Close (Esc)">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <!-- Right: Actions -->
    <div class="topbar-right">

        <!-- Low stock notification -->
        <div class="topbar-icon-btn" id="topbarNotifBtn" title="Low Stock Alerts">
            <i class="bi bi-bell"></i>
            <?php if ($lowStock > 0): ?>
                <span class="topbar-notif-badge topbar-notif-pulse"><?= $lowStock > 9 ? '9+' : $lowStock ?></span>
            <?php endif; ?>
        </div>

        <div class="topbar-divider"></div>

        <!-- User avatar / dropdown -->
        <div class="topbar-user-wrap" id="topbarDropdownWrap">
            <button class="topbar-user-btn" id="topbarUserBtn" onclick="toggleTopbarDropdown()">
                <div class="topbar-avatar-ring">
                    <div class="topbar-avatar">
                        <?= strtoupper(substr(session('user')['fullname'] ?? 'U', 0, 1)) ?>
                    </div>
                    <div class="topbar-online-dot"></div>
                </div>
                <div class="topbar-user-text">
                    <span class="topbar-user-name"><?= esc(explode(' ', session('user')['fullname'] ?? 'User')[0]) ?></span>
                    <span class="topbar-user-role"><?= esc(ucfirst($role)) ?></span>
                </div>
                <i class="bi bi-chevron-down topbar-chevron" id="topbarChevron"></i>
            </button>

            <!-- Dropdown -->
            <div id="topbarDropdown" class="topbar-dropdown">
                <!-- User info header -->
                <div class="topbar-dd-header">
                    <div class="topbar-dd-avatar">
                        <?= strtoupper(substr(session('user')['fullname'] ?? 'U', 0, 1)) ?>
                    </div>
                    <div>
                        <div class="topbar-dd-name"><?= esc(session('user')['fullname'] ?? 'User') ?></div>
                        <div class="topbar-dd-role"><?= esc(ucfirst($role)) ?></div>
                    </div>
                </div>
                <!-- Menu items -->
                <div class="topbar-dd-menu">
                    <a href="<?= base_url('profile') ?>" class="topbar-dd-item">
                        <span class="topbar-dd-item-icon"><i class="bi bi-person-circle"></i></span>
                        <span>My Profile</span>
                        <i class="bi bi-chevron-right topbar-dd-arrow"></i>
                    </a>
                    <a href="<?= base_url('dashboard') ?>" class="topbar-dd-item">
                        <span class="topbar-dd-item-icon"><i class="bi bi-grid"></i></span>
                        <span>Dashboard</span>
                        <i class="bi bi-chevron-right topbar-dd-arrow"></i>
                    </a>
                </div>
                <div class="topbar-dd-sep"></div>
                <div class="topbar-dd-menu">
                    <a href="<?= base_url('logout') ?>" class="topbar-dd-item topbar-dd-danger">
                        <span class="topbar-dd-item-icon"><i class="bi bi-box-arrow-right"></i></span>
                        <span>Sign Out</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Global search backdrop -->
<div class="topbar-backdrop" id="topbarBackdrop" onclick="closeTopbarSearch()"></div>

<style>
/* ════════ PREMIUM TOPBAR v3 ════════ */
.topbar {
    background: #fff;
    border-bottom: 1px solid var(--border);
    padding: 0 2rem;
    height: 62px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.25rem;
    position: sticky;
    top: 0;
    z-index: 200;
    box-shadow: 0 1px 0 rgba(0,0,0,0.04);
}

/* ── Left brand ── */
.topbar-left {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-shrink: 0;
}
.topbar-brand-pill {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    padding: 0.32rem 0.85rem;
    border-radius: 99px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}
.topbar-brand-name {
    font-size: 0.78rem;
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.01em;
}
.topbar-brand-sep {
    font-size: 0.72rem;
    color: rgba(255,255,255,0.35);
    font-weight: 300;
}
.topbar-brand-role {
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--accent-orange);
    letter-spacing: 0.02em;
}
.topbar-date {
    display: flex;
    align-items: center;
    gap: 0.38rem;
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--text-muted);
    white-space: nowrap;
}
.topbar-date i { font-size: 0.8rem; }

/* ── Center search trigger ── */
.topbar-search-center {
    flex: 1;
    max-width: 420px;
    position: relative;
}
.topbar-search-trigger {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.5rem 1rem;
    background: var(--bg-surface, #f5f5f5);
    border: 1.5px solid var(--border, #e5e7eb);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.18s;
    color: var(--text-muted);
    font-size: 0.83rem;
    font-family: inherit;
    font-weight: 500;
    text-align: left;
}
.topbar-search-trigger:hover {
    border-color: #c5c5c5;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    color: var(--text-heading);
}
.topbar-search-trigger i { font-size: 0.88rem; flex-shrink: 0; }
.topbar-search-trigger span { flex: 1; }
.topbar-search-trigger kbd {
    font-size: 0.62rem;
    color: var(--text-muted);
    background: #ebebeb;
    border-radius: 5px;
    padding: 0.1rem 0.42rem;
    font-family: inherit;
    font-weight: 700;
    flex-shrink: 0;
    letter-spacing: 0;
    border: 1px solid #d4d4d4;
}

/* Expanded search overlay */
.topbar-search-overlay {
    display: none;
    position: absolute;
    top: 50%;
    left: 0;
    transform: translateY(-50%);
    width: 100%;
    background: #fff;
    border: 2px solid var(--accent-orange);
    border-radius: 12px;
    box-shadow: 0 4px 24px rgba(240,72,28,0.15);
    align-items: center;
    gap: 0.6rem;
    padding: 0 1rem;
    z-index: 300;
    animation: searchSlideIn 0.15s ease;
}
.topbar-search-overlay.active { display: flex; }
@keyframes searchSlideIn {
    from { opacity:0; transform: translateY(-50%) scaleX(0.95); }
    to   { opacity:1; transform: translateY(-50%) scaleX(1); }
}
.topbar-search-overlay-icon {
    color: var(--accent-orange);
    font-size: 0.9rem;
    flex-shrink: 0;
}
.topbar-search-overlay-input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 0.9rem;
    font-family: inherit;
    color: var(--text-heading);
    padding: 0.65rem 0;
    background: transparent;
}
.topbar-search-overlay-input::placeholder { color: #c5c5c5; }
.topbar-search-close {
    width: 28px; height: 28px;
    display: flex; align-items: center; justify-content: center;
    border: none; background: #f5f5f5;
    border-radius: 7px;
    color: var(--text-muted);
    cursor: pointer;
    font-size: 0.75rem;
    flex-shrink: 0;
    transition: all 0.13s;
}
.topbar-search-close:hover { background: #eee; color: #333; }

/* Backdrop */
.topbar-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.25);
    z-index: 250;
    backdrop-filter: blur(2px);
    animation: fadeIn 0.15s ease;
}
.topbar-backdrop.active { display: block; }
@keyframes fadeIn { from { opacity:0; } to { opacity:1; } }

/* ── Right actions ── */
.topbar-right {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    flex-shrink: 0;
}
.topbar-icon-btn {
    width: 38px; height: 38px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    background: #fff;
    display: flex; align-items: center; justify-content: center;
    color: var(--text-muted);
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.15s;
    position: relative;
}
.topbar-icon-btn:hover {
    border-color: #c5c5c5;
    color: var(--text-heading);
    background: var(--bg-surface);
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}
.topbar-notif-badge {
    position: absolute; top: -5px; right: -5px;
    min-width: 17px; height: 17px;
    background: var(--accent-orange);
    border-radius: 99px;
    font-size: 0.52rem;
    font-weight: 800;
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    border: 2px solid #fff;
    padding: 0 3px;
}
.topbar-notif-pulse::before {
    content: '';
    position: absolute;
    inset: -3px;
    border-radius: 99px;
    background: rgba(240,72,28,0.35);
    animation: notifPulse 1.8s ease-out infinite;
}
@keyframes notifPulse {
    0%   { transform: scale(1);   opacity: 0.6; }
    70%  { transform: scale(1.8); opacity: 0; }
    100% { transform: scale(1.8); opacity: 0; }
}
.topbar-divider {
    width: 1px; height: 28px;
    background: var(--border);
    flex-shrink: 0;
}

/* ── User button ── */
.topbar-user-wrap { position: relative; }
.topbar-user-btn {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    padding: 0.32rem 0.6rem 0.32rem 0.32rem;
    background: transparent;
    border: 1.5px solid var(--border);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.15s;
    font-family: inherit;
    text-align: left;
}
.topbar-user-btn:hover {
    border-color: #c5c5c5;
    background: var(--bg-surface);
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}
.topbar-avatar-ring {
    position: relative;
    flex-shrink: 0;
}
.topbar-avatar {
    width: 30px; height: 30px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1a1a1a, #444);
    display: flex; align-items: center; justify-content: center;
    font-weight: 800;
    color: #fff;
    font-size: 0.78rem;
    user-select: none;
    flex-shrink: 0;
}
.topbar-online-dot {
    position: absolute; bottom: 0; right: 0;
    width: 8px; height: 8px;
    border-radius: 50%; background: #22c55e;
    border: 2px solid #fff;
}
.topbar-user-text {
    display: flex;
    flex-direction: column;
    gap: 0;
    min-width: 0;
}
.topbar-user-name {
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--text-heading);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 90px;
    line-height: 1.2;
}
.topbar-user-role {
    font-size: 0.65rem;
    font-weight: 500;
    color: var(--text-muted);
    line-height: 1.2;
}
.topbar-chevron {
    font-size: 0.65rem;
    color: var(--text-muted);
    transition: transform 0.2s;
    flex-shrink: 0;
}
.topbar-chevron.open { transform: rotate(180deg); }

/* ── Dropdown ── */
.topbar-dropdown {
    display: none;
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    width: 240px;
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 16px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.13);
    z-index: 9999;
    overflow: hidden;
    animation: dropdownSlide 0.15s ease;
}
.topbar-dropdown.open { display: block; }
@keyframes dropdownSlide {
    from { opacity:0; transform: translateY(-6px); }
    to   { opacity:1; transform: translateY(0); }
}
.topbar-dd-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 1.1rem;
    border-bottom: 1px solid var(--border);
    background: var(--bg-surface);
}
.topbar-dd-avatar {
    width: 38px; height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1a1a1a, #444);
    display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 0.88rem; color: #fff;
    flex-shrink: 0;
}
.topbar-dd-name {
    font-size: 0.88rem; font-weight: 700;
    color: var(--text-heading);
    line-height: 1.2;
}
.topbar-dd-role {
    font-size: 0.7rem; color: var(--text-muted);
    text-transform: capitalize; margin-top: 0.1rem;
}
.topbar-dd-menu { padding: 0.4rem; }
.topbar-dd-sep { height: 1px; background: var(--border); margin: 0; }
.topbar-dd-item {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.58rem 0.7rem;
    border-radius: 9px;
    text-decoration: none;
    color: var(--text-body);
    font-size: 0.83rem;
    font-weight: 500;
    transition: background 0.12s, color 0.12s;
}
.topbar-dd-item:hover {
    background: var(--bg-surface);
    color: var(--text-heading);
}
.topbar-dd-item-icon {
    width: 30px; height: 30px;
    border-radius: 8px;
    background: var(--bg-surface);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.9rem;
    color: var(--text-muted);
    flex-shrink: 0;
    transition: background 0.12s;
}
.topbar-dd-item:hover .topbar-dd-item-icon {
    background: var(--border);
    color: var(--text-heading);
}
.topbar-dd-arrow {
    font-size: 0.6rem;
    color: var(--text-muted);
    margin-left: auto;
    flex-shrink: 0;
}
.topbar-dd-danger { color: var(--danger) !important; }
.topbar-dd-danger:hover { background: #fef2f2 !important; color: var(--danger) !important; }
.topbar-dd-danger .topbar-dd-item-icon { color: var(--danger) !important; }
</style>

<script>
/* ── User dropdown ── */
function toggleTopbarDropdown() {
    const dd      = document.getElementById('topbarDropdown');
    const chevron = document.getElementById('topbarChevron');
    const isOpen  = dd.classList.contains('open');
    dd.classList.toggle('open', !isOpen);
    chevron.classList.toggle('open', !isOpen);
}
document.addEventListener('click', function(e) {
    const wrap = document.getElementById('topbarDropdownWrap');
    if (wrap && !wrap.contains(e.target)) {
        document.getElementById('topbarDropdown').classList.remove('open');
        document.getElementById('topbarChevron').classList.remove('open');
    }
});

/* ── Global Search ── */
function openTopbarSearch() {
    const overlay  = document.getElementById('topbarSearchOverlay');
    const backdrop = document.getElementById('topbarBackdrop');
    const trigger  = document.getElementById('topbarSearchBtn');
    overlay.classList.add('active');
    backdrop.classList.add('active');
    trigger.style.opacity = '0';
    setTimeout(() => document.getElementById('topbarGlobalSearch').focus(), 50);
}
function closeTopbarSearch() {
    const overlay  = document.getElementById('topbarSearchOverlay');
    const backdrop = document.getElementById('topbarBackdrop');
    const trigger  = document.getElementById('topbarSearchBtn');
    overlay.classList.remove('active');
    backdrop.classList.remove('active');
    trigger.style.opacity = '1';
    document.getElementById('topbarGlobalSearch').value = '';
}
function handleGlobalSearch(query) {
    // Hook into page-level search if it exists
    if (typeof liveSearch === 'function') liveSearch(query);
}
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        openTopbarSearch();
    }
    if (e.key === 'Escape') closeTopbarSearch();
});
</script>