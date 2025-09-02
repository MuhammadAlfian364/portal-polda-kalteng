<?= $this->extend('frontend/layout/main') ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('info')): ?>
    <div class="alert alert-info alert-dismissible fade show">
        <?= session()->getFlashdata('info') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<section class="py-5" style="background: linear-gradient(rgba(34, 40, 49, 0.8), rgba(57, 62, 70, 0.7)), url('<?= base_url('/assets/img/map-polda.jpg') ?>') center/cover no-repeat; min-height: 600px;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <h1 class="display-5 fw-bold text-white animate-fade-in">
                    Portal Dokumentasi Polda Kalteng
                </h1>
                <p class="lead text-white animate-fade-in" style="opacity: 0.9;">
                    Arsip digital kegiatan resmi Kepolisian Daerah Kalimantan Tengah.
                </p>
                <p class="text-white animate-fade-in" style="opacity: 0.8;">
                    Menyajikan dokumentasi foto dan video dari berbagai operasi, kegiatan sosial, dan pengamanan yang dilakukan oleh jajaran Polda Kalteng.
                </p>
                <a href="<?= base_url('/galeri') ?>" class="btn btn-primary mt-3 animate-fade-in">
                    <i class="bi bi-images me-2"></i> Lihat Galeri
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="<?= base_url('/assets/img/polisi.png') ?>" alt="Polda Kalteng" 
                     class="img-fluid rounded shadow-lg" 
                     style="max-width: 500px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="mb-4 text-center">Profil Singkat Polda Kalteng</h2>
        <div class="row justify-content-center">
            <div class="col-md-10">
                <p class="text-center small">
                    Kepolisian Daerah Kalimantan Tengah (Polda Kalteng) merupakan institusi kepolisian yang membawahi 14 kepolisian resor (Polres) di seluruh kabupaten/kota di Provinsi Kalimantan Tengah. Markas besarnya berlokasi di Jalan Yos Sudarso Km. 1, Kota Palangka Raya. Sejak 24 Mei 2018, Polda Kalteng memiliki kewenangan Polisi Type A, yang dipimpin oleh seorang Kapolda berpangkat Inspektur Jenderal Polisi (Irjen Pol).
                </p>
                <div class="text-center mt-4">
                    <a href="<?= base_url('/tentang') ?>" class="btn btn-outline-light">
                        Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dokumentasi Terbaru -->
<section class="py-5">
    <div class="container">
        <h2 class="mb-4 text-center">Dokumentasi Terbaru</h2>
        
        <?php if (empty($dokumentasi)): ?>
            <div class="alert alert-info text-center">Belum ada dokumentasi.</div>
        <?php else: ?>
            <div class="row">
                <?php foreach (array_slice($dokumentasi, 0, 4) as $dok): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm border-0" style="background-color: var(--card-bg);">
                        <?php if ($dok['tipe'] === 'foto'): ?>
                            <img src="<?= base_url($dok['file_path']) ?>" alt="<?= esc($dok['judul']) ?>" 
                                 class="card-img-top" style="height: 200px; object-fit: cover;">
                        <?php else: ?>
                            <video controls class="w-100" style="height: 200px; object-fit: cover;">
                                <source src="<?= base_url($dok['file_path']) ?>" type="video/mp4">
                                Browser Anda tidak mendukung video.
                            </video>
                        <?php endif; ?>
                        <div class="card-body p-3">
                            <h5 class="card-title"><?= esc($dok['judul']) ?></h5>
                            <p class="card-text small">
                                <i class="bi bi-tag"></i> 
                                <?= esc($dok['kategori_nama'] ?? 'Umum') ?>
                                &bull;
                                <?= date('d M Y', strtotime($dok['tanggal_upload'])) ?>
                            </p>
                            <p class="card-text"><?= esc(substr($dok['deskripsi'], 0, 80)) ?>...</p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="<?= base_url('/galeri') ?>" class="btn btn-primary btn-lg mt-3">
                    Lihat Semua Dokumentasi
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Formulir Kontak -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Formulir Kontak</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <form action="<?= base_url('/kontak/kirim') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap *</label>
                        <input type="text" name="nama" id="nama" class="form-control border-secondary" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" name="email" id="email" class="form-control border-secondary" required>
                    </div>

                    <div class="mb-3">
                        <label for="subjek" class="form-label">Subjek</label>
                        <input type="text" name="subjek" id="subjek" class="form-control border-secondary">
                    </div>

                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan *</label>
                        <textarea name="pesan" id="pesan" class="form-control border-secondary" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-send"></i> Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>