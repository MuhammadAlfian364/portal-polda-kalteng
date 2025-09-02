<?= $this->extend('backend/layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h2><i class="bi bi-people"></i> Kelola Pengguna</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
            <li class="breadcrumb-item">Pengguna</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><?= esc($title) ?></h3>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahUserModal">
            <i class="bi bi-person-plus"></i> Tambah Pengguna
        </button>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="50">#</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada pengguna.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $i => $u): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= esc($u['username']) ?></strong></td>
                                <td><?= esc($u['nama_lengkap']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $u['role'] === 'superadmin' ? 'danger' : 'info' ?>">
                                        <?= ucfirst($u['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($u['id'] != session()->get('user_id')): // Cegah edit diri sendiri ?>
                                        <button type="button" class="btn btn-sm btn-outline-warning"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editUserModal"
                                                onclick="fillEditUser(
                                                    <?= $u['id'] ?>,
                                                    '<?= esc($u['username'], 'js') ?>',
                                                    '<?= esc($u['nama_lengkap'], 'js') ?>',
                                                    '<?= esc($u['role'], 'js') ?>'
                                                )">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <a href="<?= base_url('/admin/user/hapus/' . $u['id']) ?>" 
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Hapus pengguna ini?')"> 
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <small>Anda</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Section -->
        <div class="card-footer">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <small>
                        Menampilkan <?= count($users) ?> dari <?= $pager->getTotal('default') ?> pengguna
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

    <!-- Modal Tambah User -->
    <div class="modal fade" id="tambahUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="<?= base_url('/admin/user/simpan') ?>" method="post">
                <div class="modal-content">
                    <div class="modal-header" style="background-color: #222831; color: #DFD0B8;">
                        <h5 class="modal-title"><i class="bi bi-person-plus"></i> Tambah Pengguna Baru</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="">

                        <div class="mb-3">
                            <label for="username" class="form-label">Username *</label>
                            <input type="text" name="username" id="username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                            <small>Minimal 6 karakter.</small>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select name="role" id="role" class="form-select">
                                <option value="admin">Admin</option>
                                <option value="superadmin">Super Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit User -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="<?= base_url('/admin/user/simpan') ?>" method="post">
                <div class="modal-content">
                    <div class="modal-header" style="background-color: #222831; color: #DFD0B8;">
                        <h5 class="modal-title"><i class="bi bi-pencil"></i> Edit Pengguna</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" id="edit_user_id">

                        <div class="mb-3">
                            <label for="edit_username" class="form-label">Username *</label>
                            <input type="text" name="username" id="edit_username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit_nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="edit_password" class="form-label">Password (Opsional)</label>
                            <input type="password" name="password" id="edit_password" class="form-control">
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti.</small>
                        </div>

                        <div class="mb-3">
                            <label for="edit_role" class="form-label">Role</label>
                            <select name="role" id="edit_role" class="form-select">
                                <option value="admin">Admin</option>
                                <option value="superadmin">Super Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Perbarui</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function fillEditUser(id, username, nama, role) {
    document.getElementById('edit_user_id').value = id;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_nama_lengkap').value = nama;
    document.getElementById('edit_role').value = role;
}
</script>

<?= $this->endSection() ?>