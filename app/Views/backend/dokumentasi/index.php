<?= $this->extend('backend/layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h2><i class="bi bi-images"></i> Kelola Dokumentasi</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
            <li class="breadcrumb-item">Dokumentasi</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><?= esc($title) ?></h3>
        <a href="<?= base_url('/admin/dokumentasi/form') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Dokumentasi
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tipe</th>
                            <th>Pratinjau</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dokumentasi as $i => $dok): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($dok['judul']) ?></td>
                            <td><?= esc($dok['kategori_nama'] ?? 'Tidak ada') ?></td>
                            <td>
                                <span class="badge bg-<?= $dok['tipe'] === 'foto' ? 'info' : 'warning' ?>">
                                    <?= ucfirst($dok['tipe']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($dok['tipe'] === 'foto'): ?>
                                    <img src="<?= base_url($dok['file_path']) ?>" alt="Foto" width="80" class="rounded">
                                <?php else: ?>
                                    <video width="80" class="rounded" muted>
                                        <source src="<?= base_url($dok['file_path']) ?>" type="video/mp4">
                                        Video
                                    </video>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('/admin/dokumentasi/form/' . $dok['id']) ?>" 
                                class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= base_url('/admin/dokumentasi/hapus/' . $dok['id']) ?>" 
                                class="btn btn-sm btn-outline-danger" 
                                title="Hapus" 
                                onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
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
                        Menampilkan <?= count($dokumentasi) ?> dari <?= $pager->getTotal('default') ?> dokumentasi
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
</div>
<?= $this->endSection() ?>