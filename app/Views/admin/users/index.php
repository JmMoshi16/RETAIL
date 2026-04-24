<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$accessMap = ['superadmin'=>'Full Access','manager'=>'Limited Admin','staff'=>'Read-Only'];
$sessionUserId = session('user')['id'] ?? 0;
?>

<style>
/* ── Team page inline styles ── */
.tm-header { display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem; }
.tm-toggle { display:flex;background:#f3f4f6;border-radius:10px;padding:3px;gap:2px; }
.tm-toggle-btn { padding:0.45rem 1.1rem;border-radius:8px;border:none;font-size:0.82rem;font-weight:600;cursor:pointer;transition:all 0.15s;color:var(--text-muted);background:transparent; }
.tm-toggle-btn.active { background:#fff;color:var(--text-heading);box-shadow:0 1px 4px rgba(0,0,0,0.1); }

.tm-toolbar { display:flex;align-items:center;gap:0.75rem;margin-bottom:1.25rem;flex-wrap:wrap; }
.tm-role-filter { display:flex;gap:0.4rem;flex-wrap:wrap; }
.tm-role-pill { padding:0.35rem 0.85rem;border-radius:20px;border:1px solid var(--border);background:#fff;color:var(--text-muted);font-size:0.78rem;font-weight:600;cursor:pointer;transition:all 0.14s; }
.tm-role-pill:hover { border-color:#ccc;color:var(--text-heading); }
.tm-role-pill.active { background:var(--accent-orange);border-color:var(--accent-orange);color:#fff; }

/* 4-column card grid */
.tm-grid { display:grid;grid-template-columns:repeat(4,1fr);gap:1rem; }
@media(max-width:1100px){.tm-grid{grid-template-columns:repeat(3,1fr);}}
@media(max-width:780px){.tm-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:500px){.tm-grid{grid-template-columns:1fr;}}

/* Member card */
.tm-card { background:#fff;border:1px solid var(--border);border-radius:16px;padding:0;overflow:hidden;transition:box-shadow 0.18s,transform 0.18s;display:flex;flex-direction:column; }
.tm-card:hover { box-shadow:0 8px 28px rgba(0,0,0,0.08);transform:translateY(-2px); }

.tm-card-top { display:flex;align-items:center;justify-content:space-between;padding:1rem 1rem 0; }
.tm-card-logo { width:32px;height:32px;border-radius:9px;background:linear-gradient(135deg,#f0481c,#ff7b00);display:flex;align-items:center;justify-content:center;flex-shrink:0; }
.tm-card-logo i { color:#fff;font-size:0.9rem; }
.tm-card-dots { background:none;border:none;color:var(--text-muted);cursor:pointer;padding:0.2rem 0.4rem;border-radius:6px;transition:background 0.12s;font-size:1rem;line-height:1; }
.tm-card-dots:hover { background:var(--bg-surface);color:var(--text-heading); }

.tm-card-body { padding:0.75rem 1rem 1rem;display:flex;flex-direction:column;align-items:center;text-align:center;flex:1; }

/* Avatar with status ring */
.tm-avatar-wrap { position:relative;margin-bottom:0.75rem; }
.tm-avatar { width:64px;height:64px;border-radius:50%;background:#e5e7eb;color:#6b7280;font-size:1.35rem;font-weight:700;display:flex;align-items:center;justify-content:center;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,0.1); }
.tm-avatar img { width:64px;height:64px;border-radius:50%;object-fit:cover; }
.tm-status-dot { position:absolute;bottom:2px;right:2px;width:12px;height:12px;border-radius:50%;border:2px solid #fff; }
.tm-status-dot.active { background:#22c55e; }
.tm-status-dot.inactive { background:#d1d5db; }
.tm-rating { position:absolute;top:-4px;left:-10px;display:flex;align-items:center;gap:2px;background:#fff;border:1px solid #fde68a;border-radius:20px;padding:1px 6px;font-size:0.65rem;font-weight:700;color:#f59e0b;white-space:nowrap;box-shadow:0 1px 4px rgba(0,0,0,0.08); }

.tm-name { font-size:0.9rem;font-weight:700;color:var(--text-heading);margin-bottom:0.15rem;width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap; }
.tm-email { font-size:0.72rem;color:var(--text-muted);margin-bottom:0.85rem;width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap; }

.tm-meta { display:grid;grid-template-columns:1fr 1fr;gap:0.35rem;width:100%;margin-bottom:1rem; }
.tm-meta-item { text-align:left; }
.tm-meta-label { font-size:0.6rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);font-weight:600;margin-bottom:0.15rem; }
.tm-meta-value { font-size:0.75rem;font-weight:700;display:flex;align-items:center;gap:0.25rem; }
.tm-meta-value.role-val { color:#3b82f6; }
.tm-meta-value.access-val { color:#22c55e; }

.tm-card-actions { display:grid;grid-template-columns:1fr 1fr;gap:0;border-top:1px solid var(--border); }
.tm-action-btn { display:flex;align-items:center;justify-content:center;gap:0.4rem;padding:0.7rem;font-size:0.78rem;font-weight:600;background:none;border:none;cursor:pointer;transition:background 0.12s;color:var(--text-body); }
.tm-action-btn:first-child { border-right:1px solid var(--border); }
.tm-action-btn:hover { background:var(--bg-surface);color:var(--text-heading); }
.tm-action-btn.primary { background:var(--accent-orange);color:#fff;border-radius:0 0 0 0; }
.tm-action-btn.primary:hover { background:#d43e18;color:#fff; }
.tm-action-btn i { font-size:0.9rem; }

/* Dropdown context menu */
.tm-dropdown { position:relative;display:inline-block; }
.tm-dropdown-menu { display:none;position:absolute;right:0;top:calc(100%+4px);background:var(--bg-card);border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,0.1);min-width:170px;z-index:9000;overflow:hidden; }
.tm-dropdown-menu.open { display:block;animation:fadeIn 0.12s ease; }
.tm-dropdown-item { display:flex;align-items:center;gap:0.6rem;padding:0.6rem 1rem;font-size:0.79rem;font-weight:500;color:var(--text-body);text-decoration:none;cursor:pointer;border:none;background:none;width:100%;text-align:left;transition:background 0.1s; }
.tm-dropdown-item:hover { background:var(--bg-surface);color:var(--text-heading); }
.tm-dropdown-item i { width:14px;text-align:center;color:var(--text-muted); }
.tm-dropdown-divider { height:1px;background:var(--border);margin:0.2rem 0; }
.tm-dropdown-item-red { color:#dc2626; }
.tm-dropdown-item-red i { color:#dc2626; }
.tm-dropdown-item-red:hover { background:#fef2f2;color:#b91c1c; }

/* Empty state */
.tm-empty { grid-column:1/-1;padding:4rem 2rem;text-align:center;color:var(--text-muted); }
.tm-empty i { font-size:3rem;opacity:0.2;display:block;margin-bottom:0.75rem; }
.tm-empty p { font-size:0.9rem; }
</style>

<!-- ── Page Header ── -->
<div class="tm-header">
    <div>
        <h1 class="sl-title" style="display:flex;align-items:center;gap:0.5rem;">
            <i class="bi bi-people-fill" style="color:var(--accent-orange);font-size:1.1rem;"></i>
            Team Members
        </h1>
        <p class="sl-subtitle">ThreadHub · <?= count($users) ?> member<?= count($users) != 1 ? 's' : '' ?> total</p>
    </div>
    <div style="display:flex;align-items:center;gap:0.75rem;">
        <!-- All / My Role toggle -->
        <div class="tm-toggle">
            <button class="tm-toggle-btn active" id="toggleAll" onclick="setToggle('all')">All</button>
            <button class="tm-toggle-btn" id="toggleMine" onclick="setToggle('mine')">My Role</button>
        </div>
        <!-- Add Member -->
        <a href="<?= base_url('/register') ?>" class="btn-create-order">
            <i class="bi bi-person-plus-fill"></i> Add Member
        </a>
    </div>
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

<!-- ── Toolbar: search + role filters ── -->
<div class="tm-toolbar">
    <!-- Search -->
    <div class="pg-search-wrap" style="max-width:260px;flex:1;">
        <i class="bi bi-search pg-search-icon"></i>
        <input type="text" id="tmSearch" class="pg-search-input" placeholder="Search members..." oninput="applyFilters()">
    </div>
    <!-- Role pills -->
    <div class="tm-role-filter">
        <button class="tm-role-pill active" data-role="all" onclick="setRoleFilter(this,'all')">
            All <span style="opacity:0.6;font-weight:400;">(<?= count($users) ?>)</span>
        </button>
        <?php
        $roleCounts = [];
        foreach ($users as $u) {
            $rn = $u['role_name'] ?? 'staff';
            $roleCounts[$rn] = ($roleCounts[$rn] ?? 0) + 1;
        }
        foreach ($roles as $rid => $rlabel):
            // find role name from users
            $rname = '';
            foreach ($users as $u) { if ($u['role_id'] == $rid) { $rname = $u['role_name'] ?? ''; break; } }
            $cnt = $roleCounts[$rname] ?? 0;
        ?>
        <button class="tm-role-pill" data-role="<?= esc($rname) ?>" onclick="setRoleFilter(this,'<?= esc($rname) ?>')">
            <?= esc($rlabel) ?> <span style="opacity:0.6;font-weight:400;">(<?= $cnt ?>)</span>
        </button>
        <?php endforeach; ?>
    </div>
    <!-- Sort -->
    <select class="form-input" style="font-size:0.78rem;padding:0.42rem 0.75rem;width:auto;border-radius:9px;margin-left:auto;" onchange="sortCards(this.value)">
        <option value="">Sort by</option>
        <option value="name">Name A–Z</option>
        <option value="role">Role</option>
        <option value="status">Status</option>
    </select>
</div>

<!-- ── Member Cards Grid ── -->
<div class="tm-grid" id="tmGrid">
    <?php if (empty($users)): ?>
    <div class="tm-empty">
        <i class="bi bi-people"></i>
        <p>No team members found.</p>
    </div>
    <?php else: foreach ($users as $u):
        $uid      = $u['id'] ?? 0;
        $uRole    = $u['role_name'] ?? 'staff';
        $uLabel   = $u['role_label'] ?? ucfirst($uRole);
        $uAccess  = $accessMap[$uRole] ?? 'Read-Only';
        $isActive = isset($u['is_active']) ? (int)$u['is_active'] : 1;
        $initial  = strtoupper(substr(strip_tags($u['name'] ?? 'U'), 0, 1));
        $email    = $u['email'] ?? '';
        $phone    = $u['phone'] ?? '';
        $isMe     = ($uid == $sessionUserId);
    ?>
    <div class="tm-card"
         data-role="<?= esc($uRole) ?>"
         data-name="<?= strtolower(esc($u['name'] ?? '')) ?>"
         data-active="<?= $isActive ?>"
         data-uid="<?= $uid ?>"
         data-email="<?= esc($email) ?>"
         data-phone="<?= esc($phone) ?>"
         data-me="<?= $isMe ? '1' : '0' ?>">

        <!-- Top row: logo + dots -->
        <div class="tm-card-top">
            <div class="tm-card-logo">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div class="tm-dropdown">
                <button class="tm-card-dots" onclick="tmToggleDropdown(this)" title="Options">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <div class="tm-dropdown-menu">
                    <!-- View Profile: opens profile info modal -->
                    <button class="tm-dropdown-item" onclick="tmViewProfile(this.closest('.tm-card'))">
                        <i class="bi bi-person-lines-fill"></i> View Profile
                    </button>
                    <!-- Change Role: opens role assignment form -->
                    <button class="tm-dropdown-item" onclick="tmChangeRole(this.closest('.tm-card'))">
                        <i class="bi bi-arrow-left-right"></i> Change Role
                    </button>
                    <div class="tm-dropdown-divider"></div>
                    <?php if (!$isMe): ?>
                    <button class="tm-dropdown-item <?= $isActive ? 'tm-dropdown-item-red' : '' ?>"
                            onclick="tmConfirmToggle(this)"
                            data-uid="<?= $uid ?>"
                            data-name="<?= esc($u['name'] ?? '—') ?>"
                            data-active="<?= $isActive ?>">
                        <i class="bi bi-<?= $isActive ? 'person-slash' : 'person-check-fill' ?>"></i>
                        <?= $isActive ? 'Disable Account' : 'Enable Account' ?>
                    </button>
                    <?php else: ?>
                    <span class="tm-dropdown-item" style="opacity:0.4;cursor:default;">
                        <i class="bi bi-lock"></i> Your Account
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Card body -->
        <div class="tm-card-body">
            <!-- Avatar -->
            <div class="tm-avatar-wrap">
                <?php if (!empty($u['profile_image']) && file_exists(FCPATH . 'uploads/profiles/' . $u['profile_image'])): ?>
                <img src="<?= base_url('uploads/profiles/' . $u['profile_image']) ?>" class="tm-avatar" alt="<?= esc($u['name']) ?>">
                <?php else: ?>
                <div class="tm-avatar"><?= $initial ?></div>
                <?php endif; ?>
                <div class="tm-status-dot <?= $isActive ? 'active' : 'inactive' ?>"></div>
                <!-- Rating badge showing user role level -->
                <div class="tm-rating">
                    <?php
                    $stars = ['superadmin'=>5,'manager'=>4,'staff'=>3];
                    $star  = $stars[$uRole] ?? 3;
                    ?>
                    <?= $star ?>.0 <i class="bi bi-star-fill" style="font-size:0.6rem;color:#f59e0b;"></i>
                </div>
            </div>

            <div class="tm-name"><?= esc($u['name'] ?? '—') ?></div>
            <div class="tm-email"><?= esc($email ?: 'No email') ?></div>

            <!-- Meta: role + access -->
            <div class="tm-meta">
                <div class="tm-meta-item">
                    <div class="tm-meta-label">Role</div>
                    <div class="tm-meta-value role-val">
                        <i class="bi bi-circle-fill" style="font-size:0.35rem;"></i>
                        <?= esc($uLabel) ?>
                    </div>
                </div>
                <div class="tm-meta-item">
                    <div class="tm-meta-label">Access</div>
                    <div class="tm-meta-value access-val">
                        <i class="bi bi-bar-chart-fill" style="font-size:0.65rem;"></i>
                        <?= $uAccess ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action buttons: use JS so we can show proper error toasts -->
        <div class="tm-card-actions">
            <button class="tm-action-btn primary" onclick="tmEmail(this.closest('.tm-card'))">
                <i class="bi bi-envelope"></i> Email
            </button>
            <button class="tm-action-btn" onclick="tmCall(this.closest('.tm-card'))">
                <i class="bi bi-telephone"></i> Call
            </button>
        </div>

    </div>
    <?php endforeach; endif; ?>
</div>

<!-- No results message -->
<div id="tmNoResults" style="display:none;padding:3rem;text-align:center;color:var(--text-muted);">
    <i class="bi bi-search" style="font-size:2.5rem;opacity:0.2;display:block;margin-bottom:0.5rem;"></i>
    <p style="font-size:0.9rem;">No members match your search.</p>
</div>

<!-- ── View Profile Modal ── -->
<div class="rl-overlay" id="tmProfileOverlay" onclick="closeTmProfileModal()"></div>
<div class="rl-modal" id="tmProfileModal" style="max-width:380px;">
    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;">
        <div id="tmProfAvatar" style="width:52px;height:52px;border-radius:50%;background:#e5e7eb;color:#6b7280;font-size:1.2rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;"></div>
        <div>
            <div id="tmProfName" style="font-weight:700;font-size:1rem;color:var(--text-heading);"></div>
            <div id="tmProfRole" style="font-size:0.75rem;color:var(--accent-orange);font-weight:600;"></div>
        </div>
        <button onclick="closeTmProfileModal()" style="margin-left:auto;background:none;border:none;font-size:1.2rem;color:var(--text-muted);cursor:pointer;"><i class="bi bi-x"></i></button>
    </div>
    <div style="display:flex;flex-direction:column;gap:0.6rem;">
        <div style="display:flex;align-items:center;gap:0.6rem;padding:0.6rem;background:var(--bg-surface);border-radius:10px;">
            <i class="bi bi-envelope" style="color:var(--accent-orange);width:16px;text-align:center;"></i>
            <div>
                <div style="font-size:0.62rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);font-weight:600;">Email</div>
                <div id="tmProfEmail" style="font-size:0.82rem;color:var(--text-heading);font-weight:500;"></div>
            </div>
            <a id="tmProfEmailLink" href="#" style="margin-left:auto;" class="btn-ghost" style="font-size:0.75rem;padding:0.3rem 0.7rem;">
                <i class="bi bi-send"></i>
            </a>
        </div>
        <div style="display:flex;align-items:center;gap:0.6rem;padding:0.6rem;background:var(--bg-surface);border-radius:10px;">
            <i class="bi bi-telephone" style="color:#22c55e;width:16px;text-align:center;"></i>
            <div>
                <div style="font-size:0.62rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);font-weight:600;">Phone</div>
                <div id="tmProfPhone" style="font-size:0.82rem;color:var(--text-heading);font-weight:500;"></div>
            </div>
            <a id="tmProfCallLink" href="#" style="margin-left:auto;" class="btn-ghost" style="font-size:0.75rem;padding:0.3rem 0.7rem;">
                <i class="bi bi-telephone-outbound"></i>
            </a>
        </div>
        <div style="display:flex;align-items:center;gap:0.6rem;padding:0.6rem;background:var(--bg-surface);border-radius:10px;">
            <i class="bi bi-shield-check" style="color:#3b82f6;width:16px;text-align:center;"></i>
            <div>
                <div style="font-size:0.62rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);font-weight:600;">Access Level</div>
                <div id="tmProfAccess" style="font-size:0.82rem;color:var(--text-heading);font-weight:500;"></div>
            </div>
        </div>
    </div>
</div>

<!-- ── Change Role Modal ── -->
<div class="rl-overlay" id="tmRoleOverlay" onclick="closeTmRoleModal()"></div>
<div class="rl-modal" id="tmRoleModal">
    <div class="rl-modal-icon" style="background:#eff6ff;">
        <i class="bi bi-arrow-left-right" style="color:#3b82f6;"></i>
    </div>
    <h3 class="rl-modal-title">Change Role</h3>
    <p class="rl-modal-body">Assign a new role to <strong id="tmRoleUserName" style="color:var(--text-heading);"></strong>.</p>
    <form id="tmRoleForm" method="POST" action="">
        <?= csrf_field() ?>
        <div style="margin-bottom:1rem;">
            <label style="font-size:0.78rem;font-weight:600;color:var(--text-muted);display:block;margin-bottom:0.4rem;">Select Role</label>
            <select name="role_id" class="form-input" style="width:100%;border-radius:10px;" required>
                <?php foreach ($roles as $rid => $rlabel): ?>
                <option value="<?= $rid ?>"><?= esc($rlabel) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="display:flex;gap:0.75rem;">
            <button type="button" class="btn-ghost" style="flex:1;justify-content:center;" onclick="closeTmRoleModal()">Cancel</button>
            <button type="submit"
                    style="flex:1;display:flex;align-items:center;justify-content:center;gap:0.4rem;padding:0.7rem;border-radius:10px;background:#3b82f6;color:#fff;font-weight:700;font-size:0.88rem;border:none;cursor:pointer;box-shadow:0 4px 12px rgba(59,130,246,0.3);">
                <i class="bi bi-check-lg"></i> Assign Role
            </button>
        </div>
    </form>
</div>

<!-- Toast notification -->
<div id="tmToast" style="position:fixed;bottom:1.5rem;right:1.5rem;z-index:99999;display:none;align-items:center;gap:0.6rem;padding:0.8rem 1.2rem;border-radius:12px;background:#1f2937;color:#fff;font-size:0.82rem;font-weight:500;box-shadow:0 8px 24px rgba(0,0,0,0.15);transition:opacity 0.2s;">
    <i class="bi" id="tmToastIcon"></i>
    <span id="tmToastMsg"></span>
</div>
<div class="rl-overlay" id="tmStatusOverlay" onclick="closeTmModal()"></div>
<div class="rl-modal" id="tmStatusModal">
    <div class="rl-modal-icon" id="tmModalIcon" style="background:#fff7ed;">
        <i class="bi bi-person-slash" style="color:#f59e0b;"></i>
    </div>
    <h3 class="rl-modal-title" id="tmModalTitle">Disable Account</h3>
    <p class="rl-modal-body">
        <span id="tmModalText">Disable account for</span>
        <strong id="tmModalName" style="color:var(--text-heading);"></strong>?
        <span id="tmModalSub">They will lose access until re-enabled.</span>
    </p>
    <form id="tmStatusForm" method="POST" action="">
        <?= csrf_field() ?>
        <div style="display:flex;gap:0.75rem;">
            <button type="button" class="btn-ghost" style="flex:1;justify-content:center;" onclick="closeTmModal()">Cancel</button>
            <button type="submit" id="tmConfirmBtn"
                    style="flex:1;display:flex;align-items:center;justify-content:center;gap:0.4rem;padding:0.7rem;border-radius:10px;background:#f59e0b;color:#fff;font-weight:700;font-size:0.88rem;border:none;cursor:pointer;box-shadow:0 4px 12px rgba(245,158,11,0.3);transition:background 0.14s;">
                <i class="bi bi-person-slash" id="tmConfirmIcon"></i>
                <span id="tmConfirmText">Disable</span>
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
<?= $this->section('javascript') ?>
<script>
const accessLabels = <?= json_encode(array_combine(
    array_map(fn($u) => $u['role_name'] ?? 'staff', $users),
    array_map(fn($u) => (['superadmin'=>'Full Access','manager'=>'Limited Admin','staff'=>'Read-Only'])[$u['role_name'] ?? 'staff'] ?? 'Read-Only', $users)
)) ?>;

/* ── Toast ── */
function showToast(msg, type = 'info') {
    const t = document.getElementById('tmToast');
    const i = document.getElementById('tmToastIcon');
    const m = document.getElementById('tmToastMsg');
    i.className = 'bi ' + (type === 'error' ? 'bi-exclamation-circle' : type === 'success' ? 'bi-check-circle' : 'bi-info-circle');
    t.style.background = type === 'error' ? '#dc2626' : type === 'success' ? '#16a34a' : '#1f2937';
    m.textContent = msg;
    t.style.display = 'flex';
    setTimeout(() => { t.style.display = 'none'; }, 3500);
}

/* ── Email button ── */
function tmEmail(card) {
    const email = card.dataset.email;
    if (!email) return showToast('No email address on record.', 'error');
    window.location.href = 'mailto:' + email;
}

/* ── Call button ── */
function tmCall(card) {
    const phone = card.dataset.phone;
    if (!phone) return showToast('No phone number on record for this member.', 'error');
    window.location.href = 'tel:' + phone;
}

/* ── View Profile modal ── */
function tmViewProfile(card) {
    document.querySelectorAll('.tm-dropdown-menu.open').forEach(m => m.classList.remove('open'));
    const name   = card.querySelector('.tm-name').textContent.trim();
    const email  = card.dataset.email;
    const phone  = card.dataset.phone;
    const role   = card.querySelector('.tm-meta-value.role-val').textContent.trim();
    const access = card.querySelector('.tm-meta-value.access-val').textContent.trim();
    const init   = name.charAt(0).toUpperCase();

    document.getElementById('tmProfAvatar').textContent = init;
    document.getElementById('tmProfName').textContent   = name;
    document.getElementById('tmProfRole').textContent   = role;
    document.getElementById('tmProfEmail').textContent  = email || 'Not on record';
    document.getElementById('tmProfPhone').textContent  = phone || 'Not on record';
    document.getElementById('tmProfAccess').textContent = access;
    document.getElementById('tmProfEmailLink').href = email ? 'mailto:' + email : '#';
    document.getElementById('tmProfCallLink').href  = phone ? 'tel:'    + phone : '#';
    if (!email) document.getElementById('tmProfEmailLink').onclick = e => { e.preventDefault(); showToast('No email on record.','error'); };
    if (!phone) document.getElementById('tmProfCallLink').onclick  = e => { e.preventDefault(); showToast('No phone on record.','error'); };

    document.getElementById('tmProfileOverlay').style.display = 'block';
    document.getElementById('tmProfileModal').classList.add('show');
}
function closeTmProfileModal() {
    document.getElementById('tmProfileOverlay').style.display = 'none';
    document.getElementById('tmProfileModal').classList.remove('show');
}

/* ── Change Role modal ── */
function tmChangeRole(card) {
    document.querySelectorAll('.tm-dropdown-menu.open').forEach(m => m.classList.remove('open'));
    const uid  = card.dataset.uid;
    const name = card.querySelector('.tm-name').textContent.trim();
    document.getElementById('tmRoleUserName').textContent = name;
    document.getElementById('tmRoleForm').action = '<?= base_url('admin/users/assign-role/') ?>' + uid;
    document.getElementById('tmRoleOverlay').style.display = 'block';
    document.getElementById('tmRoleModal').classList.add('show');
}
function closeTmRoleModal() {
    document.getElementById('tmRoleOverlay').style.display = 'none';
    document.getElementById('tmRoleModal').classList.remove('show');
}

/* ── All / My Role toggle ── */
let currentToggle = 'all', currentRole = 'all';

function setToggle(val) {
    currentToggle = val;
    document.getElementById('toggleAll').classList.toggle('active', val === 'all');
    document.getElementById('toggleMine').classList.toggle('active', val === 'mine');
    applyFilters();
}

function setRoleFilter(btn, role) {
    currentRole = role;
    document.querySelectorAll('.tm-role-pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    applyFilters();
}

function applyFilters() {
    const q = document.getElementById('tmSearch').value.toLowerCase().trim();
    const cards = document.querySelectorAll('.tm-card');
    let visible = 0;
    cards.forEach(card => {
        const matchToggle = currentToggle === 'all' || card.dataset.me === '1';
        const matchRole   = currentRole === 'all' || card.dataset.role === currentRole;
        const matchSearch = !q || card.dataset.name.includes(q) || card.textContent.toLowerCase().includes(q);
        const show = matchToggle && matchRole && matchSearch;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('tmNoResults').style.display = visible === 0 ? 'block' : 'none';
}

function sortCards(by) {
    if (!by) return;
    const grid  = document.getElementById('tmGrid');
    const cards = Array.from(grid.querySelectorAll('.tm-card'));
    cards.sort((a, b) => {
        if (by === 'name')   return a.dataset.name.localeCompare(b.dataset.name);
        if (by === 'role')   return a.dataset.role.localeCompare(b.dataset.role);
        if (by === 'status') return parseInt(b.dataset.active) - parseInt(a.dataset.active);
        return 0;
    });
    cards.forEach(c => grid.appendChild(c));
}

/* ── Three-dots dropdown ── */
function tmToggleDropdown(btn) {
    const menu = btn.nextElementSibling;
    const isOpen = menu.classList.contains('open');
    document.querySelectorAll('.tm-dropdown-menu.open').forEach(m => m.classList.remove('open'));
    if (!isOpen) menu.classList.add('open');
}
document.addEventListener('click', e => {
    if (!e.target.closest('.tm-dropdown'))
        document.querySelectorAll('.tm-dropdown-menu.open').forEach(m => m.classList.remove('open'));
});

/* ── Toggle Status modal ── */
function tmConfirmToggle(btn) {
    document.querySelectorAll('.tm-dropdown-menu.open').forEach(m => m.classList.remove('open'));
    const uid = btn.dataset.uid, name = btn.dataset.name, active = parseInt(btn.dataset.active);
    const disabling = active === 1;
    document.getElementById('tmModalName').textContent  = name;
    document.getElementById('tmModalTitle').textContent = disabling ? 'Disable Account' : 'Enable Account';
    document.getElementById('tmModalText').textContent  = disabling ? 'Disable account for' : 'Re-enable account for';
    document.getElementById('tmModalSub').textContent   = disabling ? 'They will lose access until re-enabled.' : 'They will regain full access.';
    const icon = document.getElementById('tmModalIcon');
    icon.style.background = disabling ? '#fff7ed' : '#f0fdf4';
    icon.innerHTML = disabling ? '<i class="bi bi-person-slash" style="color:#f59e0b;"></i>' : '<i class="bi bi-person-check-fill" style="color:#22c55e;"></i>';
    const btn2 = document.getElementById('tmConfirmBtn');
    btn2.style.background = disabling ? '#f59e0b' : '#22c55e';
    btn2.style.boxShadow  = disabling ? '0 4px 12px rgba(245,158,11,0.3)' : '0 4px 12px rgba(34,197,94,0.3)';
    document.getElementById('tmConfirmIcon').className   = disabling ? 'bi bi-person-slash' : 'bi bi-person-check-fill';
    document.getElementById('tmConfirmText').textContent = disabling ? 'Disable' : 'Enable';
    document.getElementById('tmStatusForm').action = '<?= base_url('admin/users/toggle-status/') ?>' + uid;
    document.getElementById('tmStatusOverlay').style.display = 'block';
    document.getElementById('tmStatusModal').classList.add('show');
}
function closeTmModal() {
    document.getElementById('tmStatusOverlay').style.display = 'none';
    document.getElementById('tmStatusModal').classList.remove('show');
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeTmModal(); closeTmProfileModal(); closeTmRoleModal();
        document.querySelectorAll('.tm-dropdown-menu.open').forEach(m => m.classList.remove('open'));
    }
});
</script>

function setToggle(val) {
    currentToggle = val;
    document.getElementById('toggleAll').classList.toggle('active', val === 'all');
    document.getElementById('toggleMine').classList.toggle('active', val === 'mine');
    applyFilters();
}

/* ── Role pill filter ── */
function setRoleFilter(btn, role) {
    currentRole = role;
    document.querySelectorAll('.tm-role-pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    applyFilters();
}

/* ── Search ── */
document.getElementById('tmSearch').addEventListener('input', applyFilters);

/* ── Combined filter ── */
function applyFilters() {
    currentSearch = document.getElementById('tmSearch').value.toLowerCase().trim();
    const cards = document.querySelectorAll('.tm-card');
    let visible = 0;

    cards.forEach(card => {
        const matchToggle = currentToggle === 'all' || card.dataset.me === '1';
        const matchRole   = currentRole === 'all' || card.dataset.role === currentRole;
        const matchSearch = !currentSearch || card.dataset.name.includes(currentSearch)
                            || card.textContent.toLowerCase().includes(currentSearch);
        const show = matchToggle && matchRole && matchSearch;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    document.getElementById('tmNoResults').style.display = visible === 0 ? 'block' : 'none';
}

/* ── Sort ── */
function sortCards(by) {
    if (!by) return;
    const grid  = document.getElementById('tmGrid');
    const cards = Array.from(grid.querySelectorAll('.tm-card'));
    cards.sort((a, b) => {
        if (by === 'name')   return a.dataset.name.localeCompare(b.dataset.name);
        if (by === 'role')   return a.dataset.role.localeCompare(b.dataset.role);
        if (by === 'status') return parseInt(b.dataset.active) - parseInt(a.dataset.active);
        return 0;
    });
    cards.forEach(c => grid.appendChild(c));
}

/* ── Three-dots dropdown ── */
function tmToggleDropdown(btn) {
    const menu   = btn.nextElementSibling;
    const isOpen = menu.classList.contains('open');
    document.querySelectorAll('.tm-dropdown-menu.open').forEach(m => m.classList.remove('open'));
    if (!isOpen) menu.classList.add('open');
}
document.addEventListener('click', e => {
    if (!e.target.closest('.tm-dropdown'))
        document.querySelectorAll('.tm-dropdown-menu.open').forEach(m => m.classList.remove('open'));
});

/* ── Toggle status modal ── */
function tmConfirmToggle(btn) {
    document.querySelectorAll('.tm-dropdown-menu.open').forEach(m => m.classList.remove('open'));
    const uid      = btn.dataset.uid;
    const name     = btn.dataset.name;
    const active   = parseInt(btn.dataset.active);
    const disabling = active === 1;

    document.getElementById('tmModalName').textContent = name;
    document.getElementById('tmModalTitle').textContent = disabling ? 'Disable Account' : 'Enable Account';
    document.getElementById('tmModalText').textContent  = disabling ? 'Disable account for' : 'Re-enable account for';
    document.getElementById('tmModalSub').textContent   = disabling ? 'They will lose access until re-enabled.' : 'They will regain full access.';

    const icon = document.getElementById('tmModalIcon');
    icon.style.background = disabling ? '#fff7ed' : '#f0fdf4';
    icon.innerHTML = disabling
        ? '<i class="bi bi-person-slash" style="color:#f59e0b;"></i>'
        : '<i class="bi bi-person-check-fill" style="color:#22c55e;"></i>';

    const btn2 = document.getElementById('tmConfirmBtn');
    btn2.style.background = disabling ? '#f59e0b' : '#22c55e';
    btn2.style.boxShadow  = disabling ? '0 4px 12px rgba(245,158,11,0.3)' : '0 4px 12px rgba(34,197,94,0.3)';
    document.getElementById('tmConfirmIcon').className  = disabling ? 'bi bi-person-slash' : 'bi bi-person-check-fill';
    document.getElementById('tmConfirmText').textContent = disabling ? 'Disable' : 'Enable';

    document.getElementById('tmStatusForm').action = '<?= base_url('admin/users/toggle-status/') ?>' + uid;
    document.getElementById('tmStatusOverlay').style.display = 'block';
    document.getElementById('tmStatusModal').classList.add('show');
}

function closeTmModal() {
    document.getElementById('tmStatusOverlay').style.display = 'none';
    document.getElementById('tmStatusModal').classList.remove('show');
}

function tmShowNoPhone() {
    alert('No phone number on record for this member.');
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeTmModal();
        document.querySelectorAll('.tm-dropdown-menu.open').forEach(m => m.classList.remove('open'));
    }
});
</script>
<?= $this->endSection() ?>
