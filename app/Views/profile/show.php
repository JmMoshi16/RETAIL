<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <div class="page-title">My Profile</div>
        <div class="page-subtitle">View and manage your account information</div>
    </div>
    <a href="<?= base_url('profile/edit') ?>" class="btn btn-dark">
        <i class="bi bi-pencil"></i> Edit Profile
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div style="background:#ecfdf5;color:#15803d;border:1px solid #bbf7d0;padding:0.85rem 1.1rem;border-radius:10px;font-size:0.85rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:0.5rem;">
        <i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:300px 1fr;gap:1.25rem;align-items:start;">

    <!-- ===== LEFT CARD: Avatar + identity ===== -->
    <div class="card" style="border-radius:16px;">
        <div style="padding:2rem 1.5rem 1.5rem;text-align:center;border-bottom:1px solid var(--border);">
            <!-- Avatar -->
            <?php if (!empty($user['profile_image'])): ?>
                <img src="<?= base_url('uploads/profiles/' . esc($user['profile_image'])) ?>"
                     alt="Profile"
                     style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:3px solid var(--border);margin-bottom:1rem;">
            <?php else: ?>
                <div style="width:96px;height:96px;border-radius:50%;background:#f3f4f6;border:3px solid var(--border);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:2.5rem;font-weight:700;color:#9ca3af;">
                    <?= strtoupper(substr($user['fullname'] ?? 'U', 0, 1)) ?>
                </div>
            <?php endif; ?>

            <div style="font-size:1.1rem;font-weight:700;color:var(--text-heading);margin-bottom:0.25rem;">
                <?= esc($user['fullname'] ?? '—') ?>
            </div>
            <div style="font-size:0.8rem;color:var(--text-muted);margin-bottom:0.75rem;">
                @<?= esc($user['username'] ?? '—') ?>
            </div>
            <span style="display:inline-block;padding:0.25rem 0.85rem;background:var(--bg-surface);border:1px solid var(--border);border-radius:999px;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-muted);">
                <?= esc(session('user')['role'] ?? 'User') ?>
            </span>
        </div>

        <!-- Quick stats -->
        <div style="padding:1rem 1.5rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:0.65rem 0;border-bottom:1px solid var(--border);">
                <span style="font-size:0.82rem;color:var(--text-muted);">Joined</span>
                <span style="font-size:0.82rem;font-weight:600;color:var(--text-heading);">
                    <?= isset($user['created_at']) ? date('M Y', strtotime($user['created_at'])) : 'Unknown' ?>
                </span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:0.65rem 0;">
                <span style="font-size:0.82rem;color:var(--text-muted);">Status</span>
                <span style="display:flex;align-items:center;gap:0.4rem;font-size:0.82rem;font-weight:600;color:var(--success);">
                    <span style="width:7px;height:7px;border-radius:50%;background:var(--success);display:inline-block;"></span>
                    Active
                </span>
            </div>
        </div>
    </div>

    <!-- ===== RIGHT: Info cards ===== -->
    <div style="display:flex;flex-direction:column;gap:1.25rem;">

        <!-- Staff Information -->
        <div class="card" style="border-radius:16px;">
            <div class="card-header">
                <div style="display:flex;align-items:center;gap:0.5rem;">
                    <i class="bi bi-person-badge" style="color:var(--accent-orange);font-size:1rem;"></i>
                    <span class="card-title" style="font-size:0.88rem;">Staff Information</span>
                </div>
            </div>
            <div style="padding:0.25rem 0;">
                <?php
                $staffFields = [
                    'Employee ID'  => $user['student_id'] ?? null,
                    'Department'   => $user['course']     ?? null,
                    'Position'     => $user['year_level'] ?? null,
                    'Branch'       => $user['section']    ?? null,
                ];
                foreach ($staffFields as $label => $value):
                ?>
                <div style="display:flex;align-items:center;padding:0.7rem 1.5rem;border-bottom:1px solid var(--border);">
                    <span style="width:40%;font-size:0.82rem;color:var(--text-muted);font-weight:500;"><?= $label ?></span>
                    <span style="font-size:0.82rem;font-weight:600;color:<?= $value ? 'var(--text-heading)' : 'var(--text-muted)' ?>;">
                        <?= $value ? esc($value) : '<span style="font-style:italic;font-weight:400;">Not set</span>' ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Contact Details -->
        <div class="card" style="border-radius:16px;">
            <div class="card-header">
                <div style="display:flex;align-items:center;gap:0.5rem;">
                    <i class="bi bi-envelope" style="color:var(--accent-orange);font-size:1rem;"></i>
                    <span class="card-title" style="font-size:0.88rem;">Contact Details</span>
                </div>
            </div>
            <div style="padding:0.25rem 0;">
                <?php
                $contactFields = [
                    'Email Address' => $user['email']   ?? null,
                    'Phone Number'  => $user['phone']   ?? null,
                    'Home Address'  => $user['address'] ?? null,
                ];
                foreach ($contactFields as $label => $value):
                ?>
                <div style="display:flex;align-items:flex-start;padding:0.7rem 1.5rem;border-bottom:1px solid var(--border);">
                    <span style="width:40%;font-size:0.82rem;color:var(--text-muted);font-weight:500;padding-top:0.05rem;"><?= $label ?></span>
                    <span style="font-size:0.82rem;font-weight:600;color:<?= $value ? 'var(--text-heading)' : 'var(--text-muted)' ?>;">
                        <?= $value ? nl2br(esc($value)) : '<span style="font-style:italic;font-weight:400;">Not set</span>' ?>
                    </span>
                </div>
                <?php endforeach; ?>
                <!-- Remove the last border -->
                <div style="height:0.25rem;"></div>
            </div>
        </div>

        <!-- Quick actions -->
        <div style="display:flex;gap:0.75rem;">
            <a href="<?= base_url('profile/edit') ?>" class="btn btn-dark" style="flex:1;justify-content:center;">
                <i class="bi bi-pencil-square"></i> Edit Profile
            </a>
            <a href="<?= base_url('logout') ?>" class="btn" style="background:#fef2f2;color:var(--danger);border:1px solid #fecaca;flex:1;justify-content:center;">
                <i class="bi bi-box-arrow-right"></i> Sign Out
            </a>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
