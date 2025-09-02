<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('/assets/css/admin.css') ?>">
    <script src="<?= base_url('/assets/js/admin.js') ?>" defer></script>
    <style>
        body {
            background: url('<?= base_url('/assets/img/map-polda.jpg') ?>') center/cover no-repeat;
            background-size: cover;
            background-attachment: fixed;
        }
        .card {
            margin-top: 50px;
            margin-bottom: 50px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-center align-items-center">
            <div class="card shadow-lg border-0" style="width: 500px; border-radius: 12px; overflow: hidden;">
                <!-- Header -->
                <div class="text-white p-4 text-center" style="background-color: #948979;">
                    <img src="<?= base_url('/assets/img/Logo-Polda-Kalteng.png') ?>" alt="Logo Polda Kalteng" 
                        class="img-fluid mb-3" style="max-width: 120px;">
                    <h3><i class="bi bi-shield-lock"></i> Portal Admin</h3>
                    <p class="small">Portal Dokumentasi Polda Kalteng</p>
                </div>

                <!-- Form Login -->
                <div class="card-body p-4">
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                                <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('/login/authenticate') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="username" class="form-label">Username *</label>
                            <div class="input-group">
                                <span class="input-group-text text-dark"><i class="bi bi-person"></i></span>
                                <input type="text" name="username" id="username" class="form-control text-dark" 
                                    value="<?= old('username') ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password *</label>
                            <div class="input-group">
                                <span class="input-group-text text-dark"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="password" class="form-control text-dark" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk
                        </button>
                    </form>

                    <div class="mt-3 d-flex align-items-center gap-2">
                        <div id="themeToggle" class="btn btn-sm" style="color: var(--accent);">
                            <i class="bi bi-sun"></i>
                        </div>
                        <a href="<?= base_url() ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-eye"></i> Kembali ke Website
                        </a>
                    </div>
                </div>

                <!-- Footer -->
                <div class="card-footer text-center small">
                    © 2025 Polda Kalteng. Hak Cipta Dilindungi.
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>