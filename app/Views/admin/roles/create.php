<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<a href="<?= base_url('/admin/roles') ?>" class="back-link">
    <i class="bi bi-arrow-left"></i> Back to Roles
</a>

<div class="sl-header" style="margin-bottom:1.75rem;">
    <div>
        <h1 class="sl-title">Create System Role</h1>
        <p class="sl-subtitle">Define a new role identifier for the access control hierarchy</p>
    </div>
</div>

<div class="pf-form-layout">
    <!-- FORM -->
    <div class="pf-form-main">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Role Details</span>
                <span style="font-size:0.72rem;color:var(--text-muted);">* Required fields</span>
            </div>
            <div style="padding:1.5rem;">

                <?php if (session('errors')): ?>
                <div class="pg-alert pg-alert-error" style="margin-bottom:1.25rem;">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>
                        <?php foreach ((array)(session('errors')) as $err): ?>
                        <div><?= esc($err) ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/roles/store') ?>" method="POST">
                    <?= csrf_field() ?>

                    <!-- Slug -->
                    <div class="form-group">
                        <label class="form-label">Role Slug <span class="pf-required">*</span></label>
                        <div class="auth-input-wrap">
                            <span style="position:absolute;left:0.95rem;font-size:0.9rem;font-weight:700;color:var(--text-muted);font-family:monospace;z-index:1;">@</span>
                            <input type="text" name="name" class="form-input"
                                   style="padding-left:2rem;font-family:monospace;"
                                   placeholder="coordinator" value="<?= old('name') ?>"
                                   oninput="this.value=this.value.toLowerCase().replace(/[^a-z0-9_-]/g,'')">
                        </div>
                        <div class="form-hint"><i class="bi bi-info-circle"></i> Lowercase letters, numbers, hyphens and underscores only.</div>
                    </div>

                    <!-- Label -->
                    <div class="form-group">
                        <label class="form-label">Display Label <span class="pf-required">*</span></label>
                        <div style="position:relative;">
                            <input type="text" name="label" class="form-input" style="padding-left:2.75rem;"
                                   placeholder="e.g. Activity Coordinator" value="<?= old('label') ?>">
                            <i class="bi bi-tag" style="position:absolute;left:0.9rem;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.9rem;pointer-events:none;"></i>
                        </div>
                        <div class="form-hint"><i class="bi bi-info-circle"></i> Human-readable name shown in the UI.</div>
                    </div>

                    <!-- Description -->
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Description <span style="color:var(--text-muted);font-weight:400;">(Optional)</span></label>
                        <textarea name="description" class="form-input form-textarea" rows="3"
                                  placeholder="Define the functional boundaries and access permissions mapped to this role..."><?= old('description') ?></textarea>
                    </div>

                    <!-- Submit -->
                    <div class="sl-submit-row" style="margin-top:1.5rem;">
                        <div></div>
                        <div style="display:flex;gap:0.75rem;">
                            <a href="<?= base_url('/admin/roles') ?>" class="btn btn-ghost">Cancel</a>
                            <button type="submit" class="btn-create-order" style="padding:0.7rem 1.5rem;">
                                <i class="bi bi-shield-plus"></i> Create Role
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SIDE PANEL -->
    <div class="pf-form-side">
        <div class="card sl-summary-card">
            <div class="card-header">
                <span class="card-title">About Roles</span>
                <i class="bi bi-shield-lock" style="color:var(--accent-orange);"></i>
            </div>
            <div style="padding:1.25rem;">
                <ul class="pf-tips-list">
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> The slug is used internally as an identifier in filters</li>
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> The label is what users see in the UI</li>
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Slugs cannot be changed once assigned to users</li>
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> The <code style="font-size:0.72rem;background:#f5f5f5;padding:0.1rem 0.35rem;border-radius:4px;">superadmin</code> role is system-protected</li>
                    <li><i class="bi bi-check-circle-fill" style="color:var(--accent-orange);"></i> Deleting a role unassigns all users from it</li>
                </ul>

                <!-- Role slug preview -->
                <div style="margin-top:1.25rem;padding:1rem;background:var(--bg-surface);border-radius:10px;border:1px solid var(--border);">
                    <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);margin-bottom:0.5rem;">Live Preview</div>
                    <div style="display:flex;align-items:center;gap:0.5rem;">
                        <span style="font-size:0.78rem;font-family:monospace;background:#fff;border:1px solid var(--border);border-radius:6px;padding:0.3rem 0.6rem;color:var(--text-heading);" id="slugPreview">@slug</span>
                        <span style="font-size:0.78rem;font-weight:600;color:var(--text-body);" id="labelPreview">Label</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Existing roles quick list -->
        <div class="card" style="margin-top:1rem;">
            <div class="card-header">
                <span class="card-title">Existing Roles</span>
            </div>
            <div style="padding:0.75rem 1.25rem;">
                <?php
                $db = \Config\Database::connect();
                $existingRoles = $db->table('roles')->select('name,label,id')->get()->getResultArray();
                foreach ($existingRoles as $er):
                ?>
                <div style="display:flex;align-items:center;justify-content:space-between;padding:0.55rem 0;border-bottom:1px solid var(--border);">
                    <div style="display:flex;align-items:center;gap:0.5rem;">
                        <i class="bi bi-dot" style="font-size:1.25rem;color:var(--accent-orange);"></i>
                        <div>
                            <div style="font-size:0.8rem;font-weight:600;color:var(--text-heading);"><?= esc($er['label']) ?></div>
                            <div style="font-size:0.66rem;color:var(--text-muted);font-family:monospace;">@<?= esc($er['name']) ?></div>
                        </div>
                    </div>
                    <a href="<?= base_url('/admin/roles/edit/' . $er['id']) ?>" style="font-size:0.7rem;color:var(--accent-orange);font-weight:600;text-decoration:none;">Edit</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('javascript') ?>
<script>
/* Live slug + label preview */
const nameInput  = document.querySelector('input[name="name"]');
const labelInput = document.querySelector('input[name="label"]');
const slugPrev   = document.getElementById('slugPreview');
const labelPrev  = document.getElementById('labelPreview');

nameInput.addEventListener('input',  () => { slugPrev.textContent  = '@' + (nameInput.value  || 'slug'); });
labelInput.addEventListener('input', () => { labelPrev.textContent = labelInput.value || 'Label'; });
</script>
<?= $this->endSection() ?>
