<?= $this->extend('backend/layout/admin_layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <h2><i class="bi bi-camera"></i> 
        <?= isset($dokumentasi) ? 'Edit' : 'Tambah' ?> Dokumentasi
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/admin/dokumentasi">Dokumentasi</a></li>
            <li class="breadcrumb-item"><?= isset($dokumentasi) ? 'Edit' : 'Tambah' ?></li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><?= esc($title) ?></h3>
        <a href="<?= base_url('/admin/dokumentasi') ?>" class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form action="<?= base_url('/admin/dokumentasi/simpan') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $dok ? $dok['id'] : '' ?>">

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul</label>
                    <input type="text" name="judul" id="judul" class="form-control" 
                        value="<?= old('judul', $dok['judul'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"><?= old('deskripsi', $dok['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kategori_id" class="form-label">Kategori</label>
                        <select name="kategori_id" id="kategori_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= ($dok['kategori_id'] ?? '') == $k['id'] ? 'selected' : '' ?>>
                                    <?= esc($k['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="tipe" class="form-label">Tipe Media</label>
                        <select name="tipe" id="tipe" class="form-select" required>
                            <option value="foto" <?= ($dok['tipe'] ?? '') === 'foto' ? 'selected' : '' ?>>Foto</option>
                            <option value="video" <?= ($dok['tipe'] ?? '') === 'video' ? 'selected' : '' ?>>Video</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label">
                        <?= ($dok['tipe'] ?? 'foto') === 'foto' ? 'Unggah Foto' : 'Unggah Video' ?>
                    </label>
                    <input type="file" name="file" id="file" class="form-control" 
                        accept="<?= ($dok['tipe'] ?? 'foto') === 'foto' ? 'image/*' : 'video/*' ?>">
                    <small class="text">
                        Biarkan kosong jika tidak ingin mengganti file.
                    </small>
                </div>

                <!-- Pratinjau File -->
                <?php if ($dok && $dok['file_path'] && file_exists(ROOTPATH . $dok['file_path'])): ?>
                    <div class="mb-3">
                        <label>Pratinjau Saat Ini</label>
                        <?php if ($dok['tipe'] === 'foto'): ?>
                            <img src="<?= base_url($dok['file_path']) ?>" alt="Pratinjau" class="img-fluid rounded" style="max-height: 200px;">
                        <?php else: ?>
                            <video controls class="rounded" style="max-height: 200px;">
                                <source src="<?= base_url($dok['file_path']) ?>" type="video/mp4">
                                Browser Anda tidak mendukung video.
                            </video>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>