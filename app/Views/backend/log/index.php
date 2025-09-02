<?= $this->extend('backend/layout/admin_layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <h2><i class="bi bi-journal-text"></i> Log Aktivitas</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
            <li class="breadcrumb-item">Log</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><?= esc($title) ?></h3>
        <button class="btn btn-primary btn-sm" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>

    <?php if (empty($logs)): ?>
        <div class="alert alert-info">Belum ada aktivitas tercatat.</div>
    <?php else: ?>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Aksi</th>
                                <th>Deskripsi</th>
                                <th>User</th>
                                <th>IP Address</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $i => $log): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><span class="badge bg-primary"><?= esc($log['aksi']) ?></span></td>
                                <td><?= esc($log['deskripsi']) ?></td>
                                <td><?= esc($log['username'] ?? 'Sistem') ?></td>
                                <td><code><?= esc($log['ip_address']) ?></code></td>
                                <td><?= date('d M Y H:i', strtotime($log['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination Section -->
            <div class="card-footer">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <small>
                            Menampilkan <?= count($logs) ?> dari <?= $pager->getTotal('default') ?> log aktivitas
                            (Halaman <?= $pager->getCurrentPage('default') ?> dari <?= $pager->getPageCount('default') ?>)
                        </small>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-end">
                            <?= $pager->links('default', 'default_full') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>