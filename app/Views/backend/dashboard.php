<?= $this->extend('backend/layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="header">
        <h3><i class="bi bi-speedometer2 me-2"></i> Dashboard Admin</h3>
        <small>Statistik sistem & aktivitas terbaru</small>
    </div>

    <br>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Dokumentasi</h5>
                    <h2 class="text-primary"><?= $total_dokumentasi ?></h2>
                    <p class="small">Foto & Video</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Pengguna</h5>
                    <h2 class="text-success"><?= $total_user ?></h2>
                    <p class="small">Akun Terdaftar</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Kategori</h5>
                    <h2 class="text-warning"><?= $total_kategori ?></h2>
                    <p class="small">Kategori Dokumentasi</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Log Terbaru -->
    <div class="card shadow-sm">
        <div class="card-header">
            <h5><i class="bi bi-clock-history"></i> Aktivitas Terakhir</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($recent_logs)): ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($recent_logs as $log): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="list-group-text"><?= esc($log['aksi']) ?></strong>
                                <small class="list-group-text"> oleh <?= esc($log['username'] ?? 'Sistem') ?></small>
                            </div>
                            <small class="list-group-text"><?= date('d M H:i', strtotime($log['created_at'])) ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="list-group-text">Belum ada aktivitas.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>