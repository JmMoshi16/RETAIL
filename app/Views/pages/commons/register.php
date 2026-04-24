<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Create Account — ThreadHub</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html, body {
    font-family: 'Inter', system-ui, sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f2f5;
    -webkit-font-smoothing: antialiased;
    padding: 1.5rem 1rem;
}

/* ── Same exact dimensions as login page ── */
.auth-wrap {
    display: flex;
    width: 940px;
    max-width: 98vw;
    min-height: 620px;
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 24px 80px rgba(0,0,0,0.12);
    overflow: hidden;
}

/* ── LEFT — Form panel ── */
.auth-form-panel {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 2.5rem 3.25rem;
    min-height: 620px;
}

/* Brand */
.auth-brand { display: flex; align-items: center; gap: 0.65rem; margin-bottom: 1.5rem; }
.auth-app-icon {
    width: 40px; height: 40px; border-radius: 11px;
    background: linear-gradient(135deg, #f0481c, #d63d15);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 12px rgba(240,72,28,0.35); flex-shrink: 0;
}
.auth-brand-name { font-size: 1rem; font-weight: 800; color: #1a1a1a; letter-spacing: -0.02em; }

.auth-heading { font-size: 1.45rem; font-weight: 800; color: #1a1a1a; letter-spacing: -0.03em; margin-bottom: 0.2rem; }
.auth-subheading { font-size: 0.8rem; color: #999; margin-bottom: 1.35rem; }

/* Tabs */
.auth-tabs {
    display: flex; background: #f3f4f6;
    border-radius: 12px; padding: 4px; margin-bottom: 1.35rem;
}
.auth-tab {
    flex: 1; padding: 0.52rem; border: none; border-radius: 9px;
    font-size: 0.84rem; font-weight: 600; cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
    background: transparent; color: #999;
    text-decoration: none; text-align: center; display: block;
}
.auth-tab.active { background: #fff; color: #1a1a1a; box-shadow: 0 1px 6px rgba(0,0,0,0.1); }

/* Alert */
.auth-alert {
    display: flex; align-items: flex-start; gap: 0.6rem;
    padding: 0.75rem 1rem; border-radius: 10px;
    font-size: 0.82rem; font-weight: 500; margin-bottom: 1rem;
    animation: slideDown 0.2s ease;
}
@keyframes slideDown { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: none; } }
.auth-alert-err { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }
.auth-alert i { margin-top: 0.05rem; flex-shrink: 0; }

/* Fields */
.auth-field { margin-bottom: 0.85rem; }
.auth-label { font-size: 0.72rem; font-weight: 700; color: #1a1a1a; letter-spacing: 0.04em; margin-bottom: 0.35rem; display: block; }
.auth-input-wrap { position: relative; display: flex; align-items: center; }
.auth-input {
    width: 100%; padding: 0.7rem 2.6rem 0.7rem 0.95rem;
    border: 1.5px solid #e5e7eb; border-radius: 11px;
    font-size: 0.875rem; font-family: inherit;
    color: #1a1a1a; background: #fff; outline: none;
    transition: border-color 0.15s, box-shadow 0.15s;
}
.auth-input::placeholder { color: #bbb; }
.auth-input:focus { border-color: #f0481c; box-shadow: 0 0 0 3.5px rgba(240,72,28,0.12); }
.auth-input-icon { position: absolute; right: 0.9rem; color: #bbb; font-size: 0.9rem; pointer-events: none; }
.auth-input-btn {
    position: absolute; right: 0.85rem;
    background: none; border: none; color: #bbb;
    cursor: pointer; font-size: 0.9rem; padding: 0.2rem;
    transition: color 0.12s; line-height: 1;
}
.auth-input-btn:hover { color: #555; }
.auth-hint { font-size: 0.7rem; color: #aaa; margin-top: 0.3rem; display: flex; align-items: center; gap: 0.3rem; }

/* ── Role cards — RADIO ONLY: one selectable at a time ── */
.auth-role-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.6rem;
    margin-bottom: 0.85rem;
}
/* Hide the native radio input */
.auth-role-card input[type="radio"] { display: none; }

.auth-role-card {
    border: 1.5px solid #e5e7eb;
    border-radius: 11px;
    padding: 0.85rem 0.5rem 0.75rem;
    text-align: center;
    cursor: pointer;
    transition: border-color 0.15s, background 0.15s, box-shadow 0.15s;
    user-select: none;
    background: #fff;
    display: block; /* label as block */
}
.auth-role-card:hover {
    border-color: #ddd;
    background: #fafafa;
}
/* Active state driven by JS only */
.auth-role-card.selected {
    border-color: #f0481c;
    background: #fff5f2;
    box-shadow: 0 0 0 3px rgba(240,72,28,0.1);
}
.auth-role-icon-wrap {
    width: 36px; height: 36px; border-radius: 10px;
    background: #f3f4f6;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 0.45rem;
    font-size: 1.05rem; color: #888;
    transition: background 0.15s, color 0.15s;
}
.auth-role-card.selected .auth-role-icon-wrap { background: rgba(240,72,28,0.12); color: #f0481c; }
.auth-role-title { font-size: 0.76rem; font-weight: 700; color: #1a1a1a; display: block; line-height: 1.2; }
.auth-role-sub   { font-size: 0.62rem; color: #aaa; display: block; margin-top: 0.1rem; }
.auth-role-card.selected .auth-role-title { color: #f0481c; }

/* Password grid */
.auth-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }

/* Verify field — hidden by default, slides in */
.auth-verify-wrap {
    overflow: hidden; max-height: 0;
    transition: max-height 0.28s cubic-bezier(0.4,0,0.2,1), opacity 0.25s;
    opacity: 0;
}
.auth-verify-wrap.visible { max-height: 110px; opacity: 1; }

/* Password strength */
.auth-pwd-strength { margin-top: 0.35rem; }
.auth-strength-bar { height: 3px; background: #e5e7eb; border-radius: 2px; overflow: hidden; margin-bottom: 0.2rem; }
.auth-strength-fill { height: 100%; border-radius: 2px; transition: width 0.3s, background 0.3s; }
.auth-strength-label { font-size: 0.65rem; font-weight: 600; }

/* Submit */
.auth-btn-primary {
    width: 100%; padding: 0.8rem;
    border: none; border-radius: 12px;
    background: linear-gradient(135deg, #f0481c, #d63d15);
    color: #fff; font-size: 0.9rem; font-weight: 700;
    cursor: pointer; letter-spacing: 0.01em;
    transition: transform 0.12s, box-shadow 0.15s;
    box-shadow: 0 4px 14px rgba(240,72,28,0.35);
    display: flex; align-items: center; justify-content: center; gap: 0.5rem;
    margin-top: 0.5rem; margin-bottom: 1rem;
    position: relative; overflow: hidden;
}
.auth-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(240,72,28,0.45); }
.auth-btn-primary:active { transform: translateY(0); }
.auth-btn-primary::after {
    content: ''; position: absolute; top: 0; left: -100%;
    width: 60%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent);
    transition: left 0.5s;
}
.auth-btn-primary:hover::after { left: 150%; }

.auth-terms { font-size: 0.72rem; color: #aaa; text-align: center; margin-bottom: 0.6rem; }
.auth-terms a { color: #f0481c; text-decoration: none; font-weight: 600; }

.auth-link-row { text-align: center; font-size: 0.8rem; color: #999; }
.auth-link-row a { color: #f0481c; font-weight: 600; text-decoration: none; }
.auth-link-row a:hover { text-decoration: underline; }

/* ── RIGHT — Visual panel ── */
.auth-visual-panel {
    width: 380px; flex-shrink: 0;
    background: #1a1a1a;
    position: relative; overflow: hidden;
    display: flex; flex-direction: column;
    align-items: flex-start; justify-content: flex-end;
    padding: 2.5rem;
    min-height: 620px;
}
.auth-visual-panel::before {
    content: ''; position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 60% 80% at 70% 20%, rgba(240,72,28,0.5) 0%, transparent 65%),
        radial-gradient(ellipse 50% 60% at 20% 80%, rgba(240,72,28,0.28) 0%, transparent 60%),
        radial-gradient(ellipse 40% 50% at 80% 70%, rgba(200,40,10,0.4) 0%, transparent 55%);
}
.auth-visual-content { position: relative; z-index: 1; width: 100%; }

.auth-steps { display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem; }
.auth-step { display: flex; align-items: flex-start; gap: 0.8rem; }
.auth-step-num {
    width: 26px; height: 26px; border-radius: 8px;
    background: rgba(240,72,28,0.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.7rem; font-weight: 800; color: #f87a5a; flex-shrink: 0;
}
.auth-step-title { font-size: 0.82rem; font-weight: 700; color: #fff; line-height: 1.2; }
.auth-step-sub { font-size: 0.7rem; color: rgba(255,255,255,0.4); }

.auth-visual-title { font-size: 1.45rem; font-weight: 800; color: #fff; letter-spacing: -0.03em; line-height: 1.2; margin-bottom: 0.5rem; }
.auth-visual-sub { font-size: 0.78rem; color: rgba(255,255,255,0.45); line-height: 1.6; }

.auth-role-tags { display: flex; gap: 0.5rem; margin-top: 1rem; flex-wrap: wrap; }
.auth-role-tag { font-size: 0.62rem; font-weight: 700; letter-spacing: 0.07em; text-transform: uppercase; padding: 0.22rem 0.6rem; border-radius: 5px; }
.rt-super { background: rgba(240,72,28,0.15); color: #f87a5a; border: 1px solid rgba(240,72,28,0.3); }
.rt-mgr   { background: rgba(34,197,94,0.12);  color: #4ade80; border: 1px solid rgba(34,197,94,0.25); }
.rt-staff { background: rgba(245,158,11,0.12); color: #fbbf24; border: 1px solid rgba(245,158,11,0.25); }

.auth-visual-copy {
    position: absolute; bottom: 1.25rem; left: 1.25rem; right: 1.25rem;
    background: rgba(255,255,255,0.05); backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.08); border-radius: 10px;
    padding: 0.65rem 1rem; font-size: 0.62rem; color: rgba(255,255,255,0.3);
    line-height: 1.5; z-index: 1;
}

@media (max-width: 700px) {
    .auth-visual-panel { display: none; }
    .auth-form-panel { padding: 2rem 1.75rem; min-height: auto; }
    .auth-wrap { border-radius: 18px; min-height: auto; }
    .auth-grid-2 { grid-template-columns: 1fr; }
    .auth-role-grid { grid-template-columns: 1fr 1fr; }
}
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>
</head>
<body>
<div class="auth-wrap">

    <!-- FORM -->
    <div class="auth-form-panel">

        <div class="auth-brand">
            <div class="auth-app-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                    <path d="M3 7C3 5.343 4.343 4 6 4h12c1.657 0 3 1.343 3 3v10c0 1.657-1.343 3-3 3H6c-1.657 0-3-1.343-3-3V7z" stroke="white" stroke-width="1.6"/>
                    <path d="M8 12h8M12 8v8" stroke="white" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </div>
            <span class="auth-brand-name">ThreadHub</span>
        </div>

        <h1 class="auth-heading">Create Account</h1>
        <p class="auth-subheading">Join the platform and start managing your store</p>

        <div class="auth-tabs">
            <a href="<?= base_url('/') ?>" class="auth-tab">Sign In</a>
            <span class="auth-tab active">Sign Up</span>
        </div>

        <?php if (session()->getFlashdata('notif_error')): ?>
        <div class="auth-alert auth-alert-err">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span><?= session()->getFlashdata('notif_error') ?></span>
        </div>
        <?php endif; ?>

        <form action="<?= base_url('register') ?>" method="POST" id="registerForm">
            <?= csrf_field() ?>

            <!-- Full Name -->
            <div class="auth-field">
                <label class="auth-label">Full Name</label>
                <div class="auth-input-wrap">
                    <input type="text" name="inputFullname" class="auth-input"
                           placeholder="Juan dela Cruz" value="<?= old('inputFullname') ?>" required>
                    <i class="bi bi-person auth-input-icon"></i>
                </div>
            </div>

            <!-- Role cards — radio, ONE at a time, Bootstrap Icons -->
            <div class="auth-field">
                <label class="auth-label">Select Your Role</label>
                <div class="auth-role-grid">

                    <label class="auth-role-card" id="card-superadmin" onclick="selectRole(event,'superadmin')">
                        <input type="radio" name="inputRole" value="superadmin" <?= old('inputRole')==='superadmin'?'checked':'' ?>>
                        <div class="auth-role-icon-wrap"><i class="bi bi-shield-lock-fill"></i></div>
                        <span class="auth-role-title">Super Admin</span>
                        <span class="auth-role-sub">Full access</span>
                    </label>

                    <label class="auth-role-card" id="card-manager" onclick="selectRole(event,'manager')">
                        <input type="radio" name="inputRole" value="manager" <?= old('inputRole')==='manager'?'checked':'' ?>>
                        <div class="auth-role-icon-wrap"><i class="bi bi-bar-chart-line-fill"></i></div>
                        <span class="auth-role-title">Manager</span>
                        <span class="auth-role-sub">Store ops</span>
                    </label>

                    <label class="auth-role-card" id="card-staff" onclick="selectRole(event,'staff')">
                        <input type="radio" name="inputRole" value="staff" <?= old('inputRole')==='staff'?'checked':'' ?>>
                        <div class="auth-role-icon-wrap"><i class="bi bi-person-badge-fill"></i></div>
                        <span class="auth-role-title">Staff</span>
                        <span class="auth-role-sub">Sales only</span>
                    </label>

                </div>
            </div>

            <!-- Verification code (reveals when role selected) -->
            <div class="auth-verify-wrap" id="verifyWrap">
                <div class="auth-field">
                    <label class="auth-label" id="verifyLabel">Verification Code</label>
                    <div class="auth-input-wrap">
                        <input type="text" name="inputVerify" id="inputVerify" class="auth-input"
                               placeholder="" value="<?= old('inputVerify') ?>">
                        <i class="bi bi-key-fill auth-input-icon"></i>
                    </div>
                    <div class="auth-hint" id="verifyHint">
                        <i class="bi bi-info-circle"></i>
                        <span id="verifyHintText"></span>
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="auth-field">
                <label class="auth-label">Email Address</label>
                <div class="auth-input-wrap">
                    <input type="email" name="inputEmail" id="inputEmail" class="auth-input"
                           placeholder="Select a role first" value="<?= old('inputEmail') ?>" required>
                    <i class="bi bi-envelope auth-input-icon"></i>
                </div>
            </div>

            <!-- Passwords -->
            <div class="auth-grid-2">
                <div class="auth-field">
                    <label class="auth-label">Password</label>
                    <div class="auth-input-wrap">
                        <input type="password" name="inputPassword" id="regPwd" class="auth-input"
                               placeholder="Min. 6 chars" required oninput="checkStrength(this.value)">
                        <button type="button" class="auth-input-btn" onclick="togglePwd('regPwd','regPwdEye')">
                            <i class="bi bi-eye" id="regPwdEye"></i>
                        </button>
                    </div>
                    <div class="auth-pwd-strength">
                        <div class="auth-strength-bar">
                            <div class="auth-strength-fill" id="strengthFill" style="width:0%;"></div>
                        </div>
                        <span class="auth-strength-label" id="strengthLabel" style="color:#bbb;"></span>
                    </div>
                </div>
                <div class="auth-field">
                    <label class="auth-label">Confirm Password</label>
                    <div class="auth-input-wrap">
                        <input type="password" name="inputPassword2" id="regPwd2" class="auth-input"
                               placeholder="Repeat" required oninput="checkMatch()">
                        <button type="button" class="auth-input-btn" onclick="togglePwd('regPwd2','regPwd2Eye')">
                            <i class="bi bi-eye" id="regPwd2Eye"></i>
                        </button>
                    </div>
                    <div class="auth-hint" id="matchHint" style="display:none;"></div>
                </div>
            </div>

            <p class="auth-terms">By creating an account you agree to our
                <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
            </p>

            <button type="submit" class="auth-btn-primary" id="registerBtn">
                <i class="bi bi-person-plus-fill"></i> Create Account
            </button>
        </form>

        <p class="auth-link-row">Already have an account? <a href="<?= base_url('/') ?>">Sign in →</a></p>
    </div>

    <!-- VISUAL -->
    <div class="auth-visual-panel">
        <div class="auth-visual-content">
            <div class="auth-steps">
                <div class="auth-step">
                    <div class="auth-step-num">1</div>
                    <div>
                        <div class="auth-step-title">Choose your role</div>
                        <div class="auth-step-sub">Admin, Manager, or Staff</div>
                    </div>
                </div>
                <div class="auth-step">
                    <div class="auth-step-num">2</div>
                    <div>
                        <div class="auth-step-title">Verify your identity</div>
                        <div class="auth-step-sub">Enter your assigned verification code</div>
                    </div>
                </div>
                <div class="auth-step">
                    <div class="auth-step-num">3</div>
                    <div>
                        <div class="auth-step-title">Access the platform</div>
                        <div class="auth-step-sub">Manage inventory, sales &amp; returns</div>
                    </div>
                </div>
            </div>
            <h2 class="auth-visual-title">Join the<br>Platform</h2>
            <p class="auth-visual-sub">Create your account to start managing<br>the Retail &amp; Apparel Hub.</p>
            <div class="auth-role-tags">
                <span class="auth-role-tag rt-super">Super Admin</span>
                <span class="auth-role-tag rt-mgr">Manager</span>
                <span class="auth-role-tag rt-staff">Staff</span>
            </div>
        </div>
        <div class="auth-visual-copy">
            © <?= date('Y') ?> ThreadHub. All rights reserved.
            Secure multi-role retail management system.
        </div>
    </div>

</div>
<script>
/* ── Role config ── */
const roleCfg = {
    superadmin: { ph:'superadmin@threadhub.com', lbl:'Admin Secret Code', hint:'Enter the super admin registration code.', vph:'e.g. SMRO@ADMIN2024' },
    manager:    { ph:'manager@threadhub.com',    lbl:'Manager ID',         hint:'Enter your assigned manager ID.',         vph:'e.g. MGR-001' },
    staff:      { ph:'staff@threadhub.com',      lbl:'Staff ID',           hint:'Enter your assigned staff ID.',           vph:'e.g. STF-0001' },
};

/*
 * selectRole — ONLY called by onclick.
 * Prevents the label's default click doubling by stopping
 * propagation, then manually checks the radio.
 */
function selectRole(e, role) {
    // Deselect ALL cards first
    document.querySelectorAll('.auth-role-card').forEach(c => c.classList.remove('selected'));

    // Select clicked card
    const card = document.getElementById('card-' + role);
    card.classList.add('selected');

    // Check its hidden radio
    const radio = card.querySelector('input[type="radio"]');
    radio.checked = true;

    // Update email placeholder
    const cfg = roleCfg[role];
    document.getElementById('inputEmail').placeholder = cfg.ph;

    // Show/update verify field
    document.getElementById('verifyLabel').textContent    = cfg.lbl;
    document.getElementById('inputVerify').placeholder   = cfg.vph;
    document.getElementById('verifyHintText').textContent = cfg.hint;
    document.getElementById('inputVerify').required = true;

    const wrap = document.getElementById('verifyWrap');
    wrap.classList.add('visible');
}

/* Restore card state on page reload (old() input) */
(function() {
    const checked = document.querySelector('input[name="inputRole"]:checked');
    if (checked) selectRole(new Event('click'), checked.value);
})();

/* ── Password visibility ── */
function togglePwd(inputId, iconId) {
    const inp = document.getElementById(inputId);
    const ico = document.getElementById(iconId);
    inp.type = inp.type === 'password' ? 'text' : 'password';
    ico.className = inp.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}

/* ── Strength meter ── */
function checkStrength(val) {
    const fill  = document.getElementById('strengthFill');
    const label = document.getElementById('strengthLabel');
    let score = 0;
    if (val.length >= 6)           score++;
    if (val.length >= 10)          score++;
    if (/[A-Z]/.test(val))         score++;
    if (/[0-9]/.test(val))         score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const levels = [
        { pct:'0%',   color:'#e5e7eb', txt:'' },
        { pct:'25%',  color:'#ef4444', txt:'Weak' },
        { pct:'50%',  color:'#f59e0b', txt:'Fair' },
        { pct:'75%',  color:'#3b82f6', txt:'Good' },
        { pct:'100%', color:'#22c55e', txt:'Strong' },
    ];
    const l = levels[Math.min(score, 4)];
    fill.style.width      = l.pct;
    fill.style.background = l.color;
    label.textContent     = l.txt;
    label.style.color     = l.color;
}

/* ── Confirm match ── */
function checkMatch() {
    const p1   = document.getElementById('regPwd').value;
    const p2   = document.getElementById('regPwd2').value;
    const hint = document.getElementById('matchHint');
    if (!p2) { hint.style.display = 'none'; return; }
    hint.style.display = 'flex';
    hint.innerHTML = p1 === p2
        ? '<i class="bi bi-check-circle-fill" style="color:#22c55e;"></i><span style="color:#22c55e;">Passwords match</span>'
        : '<i class="bi bi-x-circle-fill" style="color:#ef4444;"></i><span style="color:#ef4444;">Passwords do not match</span>';
}

/* ── Submit spinner ── */
document.getElementById('registerForm').addEventListener('submit', function() {
    const btn = document.getElementById('registerBtn');
    btn.innerHTML = '<i class="bi bi-arrow-repeat" style="display:inline-block;animation:spin 0.8s linear infinite;"></i> Creating account...';
    btn.style.opacity = '0.85';
    btn.disabled = true;
});
</script>
</body>
</html>
