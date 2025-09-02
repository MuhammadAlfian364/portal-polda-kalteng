<?= $this->extend('frontend/layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <h2 class="mb-4">Galeri Dokumentasi</h2>

        <!-- Filter Kategori -->
        <div class="mb-4">
            <div class="row">
                <div class="col-md-6">
                    <form method="GET" action="<?= base_url('/galeri') ?>">
                        <div class="input-group">
                            <select name="kategori" class="form-select">
                                <option value="">Semua Kategori</option>
                                <?php foreach ($kategori as $k): ?>
                                    <option value="<?= $k['id'] ?>" <?= (service('request')->getGet('kategori') == $k['id']) ? 'selected' : '' ?>>
                                        <?= esc($k['nama']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-primary" type="submit">Filter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Hasil Galeri -->
        <?php if (empty($dokumentasi)): ?>
            <div class="alert alert-info text-center">Tidak ada dokumentasi yang ditemukan.</div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($dokumentasi as $dok): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <?php if ($dok['tipe'] === 'foto'): ?>
                            <img src="<?= base_url($dok['file_path']) ?>" alt="<?= esc($dok['judul']) ?>" 
                                 class="card-img-top" style="height: 200px; object-fit: cover;">
                        <?php else: ?>
                            <video controls class="w-100" style="height: 200px; object-fit: cover;">
                                <source src="<?= base_url($dok['file_path']) ?>" type="video/mp4">
                                Video tidak didukung.
                            </video>
                        <?php endif; ?>
                        <div class="card-body p-3">
                            <h5 class="card-title">
                                <a href="<?= base_url('/dokumentasi/' . $dok['id']) ?>" 
                                class="text-decoration-none" style="color: var(--text);">
                                    <?= esc($dok['judul']) ?>
                                </a>
                            </h5>
                            <p class="card-text small">
                                <i class="bi bi-tag"></i> <?= esc($dok['kategori_nama'] ?? 'Tanpa Kategori') ?>
                                &bull;
                                <?= date('d M Y', strtotime($dok['tanggal_upload'])) ?>
                            </p>
                            <p class="card-text"><?= esc(substr($dok['deskripsi'], 0, 80)) ?>...</p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Pagination Section -->
        <div class="pagination-wrapper mt-5 mb-4">
            <div class="text-center mb-3">
                <small>
                    Menampilkan halaman <?= $pager->getCurrentPage('galeri') ?> dari <?= $pager->getPageCount('galeri') ?>
                    (Total: <?= $pager->getTotal('galeri') ?> dokumentasi)
                </small>
            </div>
            <div class="d-flex justify-content-center mt-4">
                <?= $pager->links('galeri', 'default_full') ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>