<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>ThreadHub — Retail Inventory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/premium.css') ?>?v=<?= time() ?>">
</head>
<body>
    <div class="layout-wrapper">
        <?= $this->include('layouts/sidebar') ?>

        <div class="main-wrapper">
            <?= $this->include('layouts/header') ?>

            <main class="content-wrapper">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert d-flex align-items-center mb-4" style="background:#ecfdf5;color:#15803d;border:1px solid #bbf7d0;padding:0.85rem 1.1rem;">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" onclick="this.closest('.alert').remove()" style="margin-left:auto;background:none;border:none;font-size:1rem;cursor:pointer;color:#15803d;">×</button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <?= $this->renderSection('javascript') ?>
</body>
</html>