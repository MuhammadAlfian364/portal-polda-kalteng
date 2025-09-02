<?= $this->extend('backend/layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h2><i class="bi bi-gear"></i> Pengaturan Website</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
            <li class="breadcrumb-item">Pengaturan</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><?= esc($title) ?></h3>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form action="<?= base_url('/admin/pengaturan/simpan') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_website" class="form-label">Nama Website</label>
                            <input type="text" name="nama_website" id="nama_website" class="form-control"
                                value="<?= esc($setting['nama_website'] ?? 'Portal Dokumentasi Polda Kalteng') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi Singkat</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"><?= esc($setting['deskripsi'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="email_kontak" class="form-label">Email Kontak</label>
                            <input type="email" name="email_kontak" id="email_kontak" class="form-control"
                                value="<?= esc($setting['email_kontak'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="no_telp" class="form-label">Nomor Telepon</label>
                            <input type="text" name="no_telp" id="no_telp" class="form-control"
                                value="<?= esc($setting['no_telp'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control" rows="3"><?= esc($setting['alamat'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="logo" class="form-label">Logo Website</label>
                            <input type="file" name="logo" id="logo" class="form-control" accept="image/*">
                            <small>Format: JPG, PNG. Ukuran maks: 2MB.</small>
                        </div>

                        <?php if (!empty($setting['logo']) && file_exists(ROOTPATH . $setting['logo'])): ?>
                            <div class="mt-3">
                                <label>Logo Saat Ini</label><br>
                                <img src="<?= base_url($setting['logo']) ?>" alt="Logo" class="img-fluid rounded" style="max-height: 100px;">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>