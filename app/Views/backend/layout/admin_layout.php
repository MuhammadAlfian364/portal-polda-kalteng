<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($data['title'] ?? 'Admin Portal') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('/assets/css/admin.css') ?>">
    <script src="<?= base_url('/assets/js/admin.js') ?>" defer></script>
    
    <!-- Favicon (opsional) -->
    <link rel="icon" href="<?= base_url('/assets/img/Logo-Polda-Kalteng.png') ?>">
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header text-center p-3 border-bottom">
            <h1>Portal Admin</h1>
            <small>Polda Kalteng</small>
        </div>
        <ul class="nav flex-column px-2 mt-3">
            <li class="nav-item">
                <a href="<?= base_url('/admin') ?>" class="nav-link">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('/admin/dokumentasi') ?>" class="nav-link">
                    <i class="bi bi-images"></i> Dokumentasi
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('/admin/kategori') ?>" class="nav-link">
                    <i class="bi bi-tags"></i> Kategori
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('/admin/user') ?>" class="nav-link">
                    <i class="bi bi-people"></i> Pengguna
                </a>
            </li>
            <li class="nav-item">
            <a href="<?= base_url('/admin/pengaturan') ?>" class="nav-link">
                    <i class="bi bi-gear"></i> Pengaturan
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('/admin/log') ?>" class="nav-link">
                    <i class="bi bi-journal-text"></i> Log Aktivitas
                </a>
            </li>
            <li class="nav-item mt-4">
                <a href="<?= base_url('/logout') ?>" class="nav-link text-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1">
        <!-- Topbar -->
        <nav class="topbar">
            <button id="sidebarToggle" class="btn btn-sm me-2 d-md-none" style="color: var(--accent);">
                <i class="bi bi-list"></i>
            </button>
            <span class="topbar-title">
                Halo, <?= esc(session()->get('nama')) ?>! 
                (<?= ucfirst(session()->get('role')) ?>)
            </span>
            <div class="d-flex align-items-center">
                <div id="themeToggle" class="btn btn-sm me-2" style="color: var(--accent);">
                    <i class="bi bi-moon"></i>
                </div>
                <a href="<?= base_url() ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-eye"></i> Lihat Website
                </a>
            </div>
        </nav>

        <main class="main-content">
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
