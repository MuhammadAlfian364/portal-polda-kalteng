<?= $this->extend('backend/layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h2><i class="bi bi-tags"></i> Kelola Kategori</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
            <li class="breadcrumb-item">Kategori</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><?= esc($title) ?></h3>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahKategoriModal">
            <i class="bi bi-plus-circle"></i> Tambah Kategori
        </button>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kategori as $i => $k): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($k['nama']) ?></td>
                            <td><?= esc($k['deskripsi']) ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-warning" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editKategoriModal"
                                        onclick="fillEditForm(<?= $k['id'] ?>, '<?= esc($k['nama'], 'js') ?>', '<?= esc($k['deskripsi'], 'js') ?>')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="<?= base_url('/admin/kategori/hapus/' . $k['id']) ?>" 
                                class="btn btn-sm btn-outline-danger" 
                                onclick="return confirm('Hapus kategori ini?')">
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
                        Menampilkan <?= count($kategori) ?> dari <?= $pager->getTotal('default') ?> kategori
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

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahKategoriModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="<?= base_url('/admin/kategori/simpan') ?>" method="post">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Kategori Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="">
                        <div class="mb-3">
                            <label>Nama Kategori</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editKategoriModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="<?= base_url('/admin/kategori/simpan') ?>" method="post">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" id="edit_id">
                        <div class="mb-3">
                            <label>Nama Kategori</label>
                            <input type="text" name="nama" id="edit_nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function fillEditForm(id, nama, deskripsi) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_deskripsi').value = deskripsi;
}
</script>

<?= $this->endSection() ?>