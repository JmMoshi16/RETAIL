<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$roleIcons = [
    'superadmin' => 'bi-shield-lock',
    'manager'    => 'bi-bar-chart-line',
    'staff'      => 'bi-person-badge',
];
$roleCount = count($roles);
?>

<!-- ── Inline styles for this page ── -->
<style>
/* Cards fill row equally — no orphan gaps */
.rl-role-cards-grid {
    display: grid;
    grid-template-columns: repeat(<?= $roleCount ?>, 1fr);
    gap: 1rem;
}
@media(max-width:900px){
    .rl-role-cards-grid { grid-template-columns: repeat(2,1fr); }
}
@media(max-width:580px){
    .rl-role-cards-grid { grid-template-columns: 1fr; }
}

/* Dropdown context menu */
.rl-dropdown { position:relative; display:inline-block; }
.rl-dropdown-menu {
    display:none;
    position:absolute;right:0;top:calc(100% + 6px);
    background:var(--bg-card);
    border:1px solid var(--border);
    border-radius:12px;
    box-shadow:0 8px 24px rgba(0,0,0,0.1);
    min-width:190px;
    z-index:9000;
    overflow:hidden;
    animation:fadeIn 0.12s ease;
}
.rl-dropdown-menu.open { display:block; }
.rl-dropdown-item {
    display:flex;align-items:center;gap:0.65rem;
    padding:0.65rem 1rem;
    font-size:0.8rem;font-weight:500;color:var(--text-body);
    text-decoration:none;cursor:pointer;border:none;background:none;width:100%;text-align:left;
    transition:background 0.12s;
}
.rl-dropdown-item:hover { background:var(--bg-surface); color:var(--text-heading); }
.rl-dropdown-item i { width:16px;text-align:center;color:var(--text-muted); }
.rl-dropdown-divider { height:1px;background:var(--border);margin:0.25rem 0; }
.rl-dropdown-item-danger { color:#dc2626; }
.rl-dropdown-item-danger i { color:#dc2626; }
.rl-dropdown-item-danger:hover { background:#fef2f2; color:#b91c1c; }

/* Row hover highlight */
.rl-account-row { transition:background 0.12s; }
.rl-account-row:hover { background:var(--bg-surface) !important; }
</style>

<!-- ── Page Header ── -->
<div class="sl-header">
    <div>
        <h1 class="sl-title" style="display:flex;align-items:center;gap:0.5rem;">
            <i class="bi bi-people" style="color:var(--accent-orange);font-size:1.1rem;"></i>
            Role Management
        </h1>
        <p class="sl-subtitle">Access is based on role. Each role unlocks specific menus and features.</p>
    </div>
    <a href="<?= base_url('/admin/roles/create') ?>" class="btn-create-order">
        <i class="bi bi-plus-lg"></i> Add Role
    </a>
</div>

<!-- Alerts -->
<?php if (session()->getFlashdata('success')): ?>
<div class="pg-alert pg-alert-success" style="margin-bottom:1rem;">
    <i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?>
</div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
<div class="pg-alert pg-alert-error" style="margin-bottom:1rem;">
    <i class="bi bi-exclamation-circle-fill"></i> <?= session()->getFlashdata('error') ?>
</div>
<?php endif; ?>

<!-- ══════════════════════════════
     ROLE CARDS — fills full width
     ══════════════════════════════ -->
<div class="rl-role-cards-grid">
    <?php foreach ($roles as $role):
        $icon    = $roleIcons[$role['name']] ?? 'bi-person';
        $members = $usersByRole[$role['id']] ?? [];
    ?>
    <div class="card rl-role-card">

        <!-- Card header -->
        <div class="rl-card-head">
            <div style="display:flex;align-items:center;gap:0.65rem;">
                <div class="rl-role-icon">
                    <i class="bi <?= $icon ?>"></i>
                </div>
                <div>
                    <div class="rl-role-title"><?= esc($role['label']) ?></div>
                    <div class="rl-role-slug">@<?= esc($role['name']) ?> &middot; <?= $role['user_count'] ?> user<?= $role['user_count'] != 1 ? 's' : '' ?></div>
                </div>
            </div>
            <!-- "See All" scrolls to table and filters to this role -->
            <button class="rl-see-all"
                    onclick="jumpToRoleTab('<?= esc($role['name']) ?>')"
                    title="See all <?= esc($role['label']) ?> accounts">
                See All
            </button>
        </div>

        <!-- Member rows (first 3) -->
        <div class="rl-members">
            <?php if (empty($members)): ?>
            <div class="rl-empty-members">
                <i class="bi bi-person-dash"></i> No users assigned yet
            </div>
            <?php else: foreach (array_slice($members, 0, 3) as $m): ?>
            <div class="rl-member-row">
                <div style="width:30px;height:30px;border-radius:50%;background:#e5e7eb;color:#6b7280;font-size:0.72rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;line-height:1;">
                    <?= strtoupper(substr(strip_tags($m['name'] ?? 'U'), 0, 1)) ?>
                </div>
                <div class="rl-member-info">
                    <div class="rl-member-name"><?= esc($m['name'] ?? '—') ?></div>
                    <div class="rl-member-email"><?= esc($m['email'] ?? '—') ?></div>
                </div>
                <span class="rl-badge-enabled">Enabled</span>
            </div>
            <?php endforeach; endif; ?>

            <?php if (count($members) > 3): ?>
            <div style="padding:0.55rem 0;font-size:0.72rem;color:var(--text-muted);text-align:center;">
                +<?= count($members) - 3 ?> more &mdash;
                <button onclick="jumpToRoleTab('<?= esc($role['name']) ?>')" style="background:none;border:none;color:var(--accent-orange);font-size:0.72rem;font-weight:600;cursor:pointer;padding:0;">View all</button>
            </div>
            <?php endif; ?>
        </div>

        <!-- Card footer -->
        <div class="rl-card-foot">
            <a href="<?= base_url('/admin/roles/edit/' . $role['id']) ?>" class="rl-foot-btn">
                <i class="bi bi-gear"></i> Manage
            </a>
            <?php if ($role['name'] !== 'superadmin'): ?>
            <button class="rl-foot-btn rl-foot-btn-del"
                    data-id="<?= $role['id'] ?>"
                    data-label="<?= esc($role['label']) ?>"
                    data-count="<?= $role['user_count'] ?>"
                    onclick="openDeleteModal(this)">
                <i class="bi bi-trash3"></i> Delete
            </button>
            <?php else: ?>
            <span class="rl-foot-btn" style="cursor:default;opacity:0.38;" title="System protected">
                <i class="bi bi-lock"></i> Protected
            </span>
            <?php endif; ?>
        </div>

    </div>
    <?php endforeach; ?>
</div>

<!-- ══════════════════════════════
     ADMINISTRATOR ACCOUNTS TABLE
     ══════════════════════════════ -->
<div class="card" id="accountsCard" style="margin-top:1.25rem;">

    <!-- Card header -->
    <div style="display:flex;align-items:center;justify-content:space-between;padding:1.1rem 1.5rem;border-bottom:1px solid var(--border);flex-wrap:wrap;gap:0.75rem;">
        <div style="display:flex;align-items:center;gap:0.5rem;">
            <i class="bi bi-people" style="color:var(--accent-orange);font-size:1rem;"></i>
            <span style="font-size:0.92rem;font-weight:700;color:var(--text-heading);">Administrator Accounts</span>
        </div>
        <div style="display:flex;align-items:center;gap:0.65rem;">
            <div class="pg-search-wrap" style="max-width:230px;">
                <i class="bi bi-search pg-search-icon"></i>
                <input type="text" id="accountSearch" placeholder="Search accounts..."
                       class="pg-search-input" oninput="applyFilters()">
            </div>
            <select class="form-input" style="font-size:0.78rem;padding:0.42rem 0.75rem;width:auto;border-radius:9px;"
                    onchange="sortAccounts(this.value)">
                <option value="">Sort by</option>
                <option value="name">Name A–Z</option>
                <option value="role">Role</option>
            </select>
        </div>
    </div>

    <!-- Tab filters -->
    <div id="roleTabBar" style="display:flex;align-items:center;padding:0 1.5rem;border-bottom:1px solid var(--border);overflow-x:auto;gap:0;">
        <button class="rl-tab active" id="tab-all" onclick="filterTab(this,'all')">
            All <span class="rl-tab-badge"><?= count($allUsers) ?></span>
        </button>
        <?php foreach ($roles as $r): ?>
        <button class="rl-tab" id="tab-<?= esc($r['name']) ?>" onclick="filterTab(this,'<?= esc($r['name']) ?>')">
            <?= esc($r['label']) ?> <span class="rl-tab-badge"><?= $r['user_count'] ?></span>
        </button>
        <?php endforeach; ?>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table mb-0" id="accountsTable"
               style="color:var(--text-body);border-color:var(--border);width:100%;table-layout:fixed;">
            <!-- Distribute columns across full width matching reference -->
            <colgroup>
                <col style="width:24%">  <!-- Account -->
                <col style="width:26%">  <!-- Email -->
                <col style="width:15%">  <!-- Role -->
                <col style="width:15%">  <!-- Access -->
                <col style="width:13%">  <!-- Status -->
                <col style="width:7%">   <!-- Actions -->
            </colgroup>
            <thead>
                <tr style="background:var(--bg-surface);">
                    <th style="padding:0.85rem 1rem 0.85rem 1.75rem;font-size:0.68rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid var(--border);border-top:none;">Account</th>
                    <th style="padding:0.85rem 1rem;font-size:0.68rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid var(--border);border-top:none;">Email Address</th>
                    <th style="padding:0.85rem 1rem;font-size:0.68rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid var(--border);border-top:none;">Role</th>
                    <th style="padding:0.85rem 1rem;font-size:0.68rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid var(--border);border-top:none;">Access</th>
                    <th style="padding:0.85rem 1rem;font-size:0.68rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid var(--border);border-top:none;">Status</th>
                    <th style="padding:0.85rem 1rem;font-size:0.68rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid var(--border);border-top:none;"></th>
                </tr>
            </thead>
            <tbody id="accountsTbody">
                <?php if (empty($allUsers)): ?>
                <tr>
                    <td colspan="6" style="padding:3rem;text-align:center;color:var(--text-muted);">
                        <i class="bi bi-people" style="font-size:2rem;opacity:0.2;display:block;margin-bottom:0.5rem;"></i>
                        No accounts found.
                    </td>
                </tr>
                <?php else: foreach ($allUsers as $u):
                    $uRole  = $u['role_name'] ?? 'staff';
                    $uId    = $u['id'] ?? 0;
                    $accessMap   = ['superadmin'=>'Full Access','manager'=>'Limited Admin','staff'=>'Read-Only'];
                    $accessLevel = $accessMap[$uRole] ?? 'Read-Only';
                ?>
                <tr class="rl-account-row"
                    data-role="<?= esc($uRole) ?>"
                    data-id="<?= $uId ?>"
                    data-active="<?= isset($u['is_active']) ? (int)$u['is_active'] : 1 ?>"
                    data-name="<?= strtolower(esc($u['name'] ?? '')) ?>"
                    data-uid="<?= $uId ?>">
                    <!-- Account -->
                    <td style="padding:1rem 1rem 1rem 1.75rem;border-bottom:1px solid var(--border);overflow:hidden;">
                        <div style="display:flex;align-items:center;gap:0.75rem;min-width:0;">
                            <div style="width:34px;height:34px;border-radius:50%;background:#e5e7eb;color:#6b7280;font-size:0.78rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;line-height:1;font-family:'Inter',sans-serif;">
                                <?= strtoupper(substr(strip_tags($u['name'] ?? 'U'), 0, 1)) ?>
                            </div>
                            <span style="font-weight:600;color:var(--text-heading);font-size:0.865rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= esc($u['name'] ?? '—') ?></span>
                        </div>
                    </td>
                    <!-- Email -->
                    <td style="padding:1rem;border-bottom:1px solid var(--border);font-size:0.82rem;color:var(--text-muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= esc($u['email'] ?? '—') ?></td>
                    <!-- Role -->
                    <td style="padding:1rem;border-bottom:1px solid var(--border);font-size:0.82rem;color:var(--text-body);font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= esc($u['role_label'] ?? ucfirst($uRole)) ?></td>
                    <!-- Access -->
                    <td style="padding:1rem;border-bottom:1px solid var(--border);font-size:0.82rem;color:var(--text-body);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= $accessLevel ?></td>
                    <!-- Status -->
                    <td style="padding:1rem;border-bottom:1px solid var(--border);">
                        <?php $isActive = isset($u['is_active']) ? (int)$u['is_active'] : 1; ?>
                        <?php if ($isActive): ?>
                        <span class="rl-badge-enabled">Enabled</span>
                        <?php else: ?>
                        <span class="rl-badge-disabled">Disabled</span>
                        <?php endif; ?>
                    </td>
                    <!-- Actions — functional dropdown -->
                    <td style="padding:1rem;border-bottom:1px solid var(--border);text-align:center;position:relative;">
                        <div class="rl-dropdown">
                            <button class="rl-dots-btn" onclick="toggleDropdown(this)" title="More options">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <div class="rl-dropdown-menu">
                                <a href="<?= base_url('/admin/users') ?>" class="rl-dropdown-item">
                                    <i class="bi bi-person-lines-fill"></i> View Profile
                                </a>
                                <a href="<?= base_url('/admin/users') ?>" class="rl-dropdown-item">
                                    <i class="bi bi-pencil"></i> Edit User
                                </a>
                                <div class="rl-dropdown-divider"></div>
                                <a href="<?= base_url('/admin/roles') ?>" class="rl-dropdown-item">
                                    <i class="bi bi-arrow-left-right"></i> Change Role
                                </a>
                                <div class="rl-dropdown-divider"></div>
                                <?php $isActive = isset($u['is_active']) ? (int)$u['is_active'] : 1; ?>
                                <button class="rl-dropdown-item rl-dropdown-item-danger"
                                        onclick="confirmToggle(this)"
                                        data-uid="<?= $uId ?>"
                                        data-name="<?= esc($u['name'] ?? '—') ?>"
                                        data-active="<?= $isActive ?>">
                                    <i class="bi bi-<?= $isActive ? 'person-slash' : 'person-check' ?>"></i>
                                    <?= $isActive ? 'Disable Account' : 'Enable Account' ?>
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Empty filter state -->
    <div id="rlNoResults" style="display:none;flex-direction:column;align-items:center;padding:3rem;color:var(--text-muted);">
        <i class="bi bi-search" style="font-size:2rem;opacity:0.25;margin-bottom:0.5rem;"></i>
        <p style="font-size:0.85rem;">No accounts match your search.</p>
    </div>

    <!-- Table footer -->
    <div style="display:flex;align-items:center;justify-content:space-between;padding:0.9rem 1.5rem;border-top:1px solid var(--border);">
        <span style="font-size:0.75rem;color:var(--text-muted);">
            Showing <strong id="rlVisibleCount" style="color:var(--text-heading);"><?= count($allUsers) ?></strong>
            of <?= count($allUsers) ?> accounts
        </span>
        <a href="<?= base_url('/admin/users') ?>" class="btn-create-order" style="font-size:0.78rem;padding:0.45rem 1rem;">
            <i class="bi bi-person-lines-fill"></i> Manage Users
        </a>
    </div>

</div>

<!-- ══════════════════════════
     DELETE MODAL
     ══════════════════════════ -->
<div class="rl-overlay" id="deleteOverlay" onclick="closeDeleteModal()"></div>
<div class="rl-modal" id="deleteModal">
    <div class="rl-modal-icon">
        <i class="bi bi-exclamation-triangle-fill"></i>
    </div>
    <h3 class="rl-modal-title">Delete Role</h3>
    <p class="rl-modal-body">
        Are you sure you want to permanently delete the role
        <strong id="deleteRoleLabel" style="color:var(--text-heading);"></strong>?
        This cannot be undone.
    </p>
    <div class="pg-alert pg-alert-error" id="deleteWarning" style="display:none;margin-bottom:1rem;font-size:0.78rem;">
        <i class="bi bi-people-fill"></i>
        <span id="deleteWarningText"></span>
    </div>
    <div style="display:flex;gap:0.75rem;">
        <button class="btn-ghost" style="flex:1;justify-content:center;" onclick="closeDeleteModal()">Cancel</button>
        <a href="#" id="deleteConfirmBtn" class="rl-modal-confirm">
            <i class="bi bi-trash3-fill"></i> Delete Role
        </a>
    </div>
</div>

<!-- DISABLE / ENABLE CONFIRM MODAL -->
<div class="rl-overlay" id="disableOverlay" onclick="closeDisableModal()"></div>
<div class="rl-modal" id="disableModal">
    <div class="rl-modal-icon" id="disableModalIcon" style="background:#fff7ed;">
        <i class="bi bi-person-slash" style="color:#f59e0b;"></i>
    </div>
    <h3 class="rl-modal-title" id="disableModalTitle">Disable Account</h3>
    <p class="rl-modal-body">
        <span id="disableModalText">Disable account for</span>
        <strong id="disableUserName" style="color:var(--text-heading);"></strong>?
        They will lose access until re-enabled.
    </p>
    <!-- Actual form that POSTs to toggle-status endpoint -->
    <form id="disableForm" method="POST" action="">
        <?= csrf_field() ?>
        <div style="display:flex;gap:0.75rem;">
            <button type="button" class="btn-ghost" style="flex:1;justify-content:center;" onclick="closeDisableModal()">Cancel</button>
            <button type="submit" id="disableConfirmBtn"
                    style="flex:1;display:flex;align-items:center;justify-content:center;gap:0.4rem;padding:0.7rem;border-radius:10px;background:#f59e0b;color:#fff;font-weight:700;font-size:0.88rem;border:none;cursor:pointer;box-shadow:0 4px 12px rgba(245,158,11,0.3);transition:background 0.14s;">
                <i class="bi bi-person-slash" id="disableConfirmIcon"></i>
                <span id="disableConfirmText">Disable</span>
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
<?= $this->section('javascript') ?>
<script>
/* ════════════════════════════
   TAB FILTERS
   ════════════════════════════ */
let currentTab = 'all';

function filterTab(btn, role) {
    currentTab = role;
    document.querySelectorAll('.rl-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    applyFilters();
}

/* Called from "See All" on role cards — scrolls + activates tab */
function jumpToRoleTab(role) {
    // Scroll to accounts card
    document.getElementById('accountsCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
    // Wait for scroll then activate tab
    setTimeout(() => {
        const tabBtn = document.getElementById('tab-' + role);
        if (tabBtn) filterTab(tabBtn, role);
    }, 350);
}

/* ════════════════════════════
   SEARCH + FILTER
   ════════════════════════════ */
function applyFilters() {
    const q    = document.getElementById('accountSearch').value.toLowerCase().trim();
    const rows = document.querySelectorAll('.rl-account-row');
    let visible = 0;
    rows.forEach(row => {
        const matchRole = currentTab === 'all' || row.dataset.role === currentTab;
        const matchQ    = !q || row.dataset.name.includes(q) || row.textContent.toLowerCase().includes(q);
        const show = matchRole && matchQ;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('rlVisibleCount').textContent = visible;
    const nr = document.getElementById('rlNoResults');
    nr.style.display = visible === 0 ? 'flex' : 'none';
}

/* ════════════════════════════
   SORT
   ════════════════════════════ */
function sortAccounts(by) {
    if (!by) return;
    const tbody = document.getElementById('accountsTbody');
    const rows  = Array.from(tbody.querySelectorAll('.rl-account-row'));
    rows.sort((a, b) => {
        if (by === 'name') return a.dataset.name.localeCompare(b.dataset.name);
        if (by === 'role') return a.dataset.role.localeCompare(b.dataset.role);
        return 0;
    });
    rows.forEach(r => tbody.appendChild(r));
}

/* ════════════════════════════
   THREE-DOTS DROPDOWN
   ════════════════════════════ */
function toggleDropdown(btn) {
    const menu = btn.nextElementSibling;
    const isOpen = menu.classList.contains('open');

    // Close all open dropdowns first
    document.querySelectorAll('.rl-dropdown-menu.open').forEach(m => m.classList.remove('open'));

    if (!isOpen) {
        menu.classList.add('open');
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.rl-dropdown')) {
        document.querySelectorAll('.rl-dropdown-menu.open').forEach(m => m.classList.remove('open'));
    }
});

/* ════════════════════════════
   DELETE ROLE MODAL
   ════════════════════════════ */
function openDeleteModal(btn) {
    document.getElementById('deleteRoleLabel').textContent = '"' + btn.dataset.label + '"';
    document.getElementById('deleteConfirmBtn').href = '<?= base_url('/admin/roles/delete/') ?>' + btn.dataset.id;
    const count = parseInt(btn.dataset.count) || 0;
    const warn  = document.getElementById('deleteWarning');
    document.getElementById('deleteWarningText').textContent =
        count + ' user(s) will be unassigned from this role upon deletion.';
    warn.style.display = count > 0 ? 'flex' : 'none';
    document.getElementById('deleteOverlay').style.display = 'block';
    document.getElementById('deleteModal').classList.add('show');
}
function closeDeleteModal() {
    document.getElementById('deleteOverlay').style.display = 'none';
    document.getElementById('deleteModal').classList.remove('show');
}

/* ════════════════════════════
   DISABLE / ENABLE MODAL
   ════════════════════════════ */
function confirmToggle(btn) {
    // Close any open dropdown
    document.querySelectorAll('.rl-dropdown-menu.open').forEach(m => m.classList.remove('open'));

    const uid    = btn.dataset.uid;
    const name   = btn.dataset.name;
    const active = parseInt(btn.dataset.active);
    const isDisabling = active === 1;

    // Update modal text, icon and button color based on action
    document.getElementById('disableUserName').textContent   = name;
    document.getElementById('disableModalTitle').textContent = isDisabling ? 'Disable Account' : 'Enable Account';
    document.getElementById('disableModalText').textContent  = isDisabling
        ? 'Disable account for'
        : 'Re-enable account for';

    const icon = document.getElementById('disableModalIcon');
    icon.style.background = isDisabling ? '#fff7ed' : '#f0fdf4';
    icon.innerHTML = isDisabling
        ? '<i class="bi bi-person-slash" style="color:#f59e0b;"></i>'
        : '<i class="bi bi-person-check-fill" style="color:#22c55e;"></i>';

    const confirmBtn = document.getElementById('disableConfirmBtn');
    confirmBtn.style.background    = isDisabling ? '#f59e0b' : '#22c55e';
    confirmBtn.style.boxShadow     = isDisabling ? '0 4px 12px rgba(245,158,11,0.3)' : '0 4px 12px rgba(34,197,94,0.3)';
    document.getElementById('disableConfirmIcon').className = isDisabling ? 'bi bi-person-slash' : 'bi bi-person-check-fill';
    document.getElementById('disableConfirmText').textContent = isDisabling ? 'Disable' : 'Enable';

    // Set form action to toggle-status endpoint
    document.getElementById('disableForm').action = '<?= base_url('admin/users/toggle-status/') ?>' + uid;

    document.getElementById('disableOverlay').style.display = 'block';
    document.getElementById('disableModal').classList.add('show');
}

function closeDisableModal() {
    document.getElementById('disableOverlay').style.display = 'none';
    document.getElementById('disableModal').classList.remove('show');
}

/* Close modals on ESC */
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeDeleteModal();
        closeDisableModal();
        document.querySelectorAll('.rl-dropdown-menu.open').forEach(m => m.classList.remove('open'));
    }
});
</script>
<?= $this->endSection() ?>
