<?= $this->extend('backend/layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="py-4">
    <h2>Testing Dashboard</h2>
    
    <div class="row">
        <div class="col-md-6">
            <h4>Data Testing</h4>
            <ul>
                <li>Total Dokumentasi: <?= $data['total_dokumentasi'] ?? 'N/A' ?></li>
                <li>Total User: <?= $data['total_user'] ?? 'N/A' ?></li>
                <li>Log Hari Ini: <?= $data['log_hari_ini'] ?? 'N/A' ?></li>
                <li>Total Kategori: <?= $data['total_kategori'] ?? 'N/A' ?></li>
            </ul>
        </div>
        
        <div class="col-md-6">
            <h4>Session Testing</h4>
            <ul>
                <li>User: <?= session()->get('nama') ?? 'Guest' ?></li>
                <li>Role: <?= session()->get('role') ?? 'Unknown' ?></li>
                <li>Helper Test: <?= time_ago(date('Y-m-d H:i:s')) ?></li>
            </ul>
        </div>
    </div>
    
    <div class="alert alert-info">
        <strong>Status:</strong> Jika semua data muncul dengan benar, maka perbaikan berhasil!
    </div>
</div>

<?= $this->endSection() ?>
