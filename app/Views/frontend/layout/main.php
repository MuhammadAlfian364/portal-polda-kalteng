<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Portal Dokumentasi Polda Kalteng') ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?= base_url('/assets/css/frontend.css') ?>">

    <!-- JS -->
    <script src="<?= base_url('/assets/js/frontend.js') ?>" defer></script>
    
    <!-- Favicon (opsional) -->
    <link rel="icon" href="<?= base_url('/assets/img/Logo-Polda-Kalteng.png') ?>">

    <style>
        .pagination {
            display: flex;
            justify-content: center;
            margin: 40px 0;
            gap: 8px;
        }

        .page-link {
            color: #6c757d;
            border: 2px solid #e9ecef;
            border-radius: 10px !important;
            padding: 10px 18px;
            font-weight: 500;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .page-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .page-link:hover::before {
            left: 100%;
        }

        .page-link:hover {
            background: linear-gradient(135deg, #948979 0%, #7a6b5c 100%);
            color: white;
            border-color: #948979;
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, #948979 0%, #7a6b5c 100%);
            border-color: #948979;
            color: white;
            box-shadow: 0 6px 12px rgba(148,137,121,0.4);
            transform: scale(1.1);
        }

        .page-item.disabled .page-link {
            background: #f8f9fa;
            color: #6c757d;
            border-color: #dee2e6;
            opacity: 0.6;
            transform: none;
        }

        .page-link:focus {
            box-shadow: 0 0 0 0.3rem rgba(148, 137, 121, 0.25);
        }

        /* Previous/Next buttons with icons */
        .page-item:first-child .page-link,
        .page-item:last-child .page-link {
            font-weight: bold;
        }

        .page-item:first-child .page-link::before {
            content: '« ';
        }

        .page-item:last-child .page-link::after {
            content: ' »';
        }

        /* Responsive pagination */
        @media (max-width: 576px) {
            .pagination {
                flex-wrap: wrap;
                gap: 4px;
                margin: 30px 0;
            }
            .page-link {
                padding: 8px 14px;
                font-size: 0.875rem;
                border-radius: 8px !important;
            }
            .page-item.active .page-link {
                transform: scale(1.05);
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: var(--primary);">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url() ?>">
            <img src="<?= base_url('/assets/img/logo-polda-kalteng.png') ?>" alt="Logo Polda Kalteng">
            <span>Polda Kalteng</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= current_url(true)->getSegment(1) == '' ? 'active' : '' ?>" 
                       href="<?= base_url() ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= current_url(true)->getSegment(1) == 'tentang' ? 'active' : '' ?>" 
                       href="<?= base_url('/tentang') ?>">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= current_url(true)->getSegment(1) == 'galeri' ? 'active' : '' ?>" 
                       href="<?= base_url('/galeri') ?>">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= current_url(true)->getSegment(1) == 'kontak' ? 'active' : '' ?>" 
                       href="<?= base_url('/kontak') ?>">Kontak</a>
                </li>

                <!-- Theme Toggle -->
                <li class="nav-item d-flex align-items-center ms-3">
                    <div class="theme-toggle" id="themeToggle">
                        <i class="bi bi-moon"></i>
                    </div>
                </li>

                <hr style="color: var(--accent);">

                <!-- Tombol Login -->
                <li class="nav-item d-flex align-items-center ms-3">
                    <a class="btn btn-login" href="<?= base_url('/login') ?>">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Konten Utama -->
<main class="flex-grow-1">
    <?= $this->renderSection('content') ?>
</main>

<!-- Footer -->
<?= $this->include('frontend/layout/footer') ?>

<!-- JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>