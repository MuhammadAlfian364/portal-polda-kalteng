<?= $this->extend('frontend/layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5 bg-light">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('/galeri') ?>" class="text-decoration-none">Galeri</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail Dokumentasi</li>
            </ol>
        </nav>

        <!-- Back Button -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="<?= base_url('/galeri') ?>" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-arrow-left-circle me-2"></i>Kembali ke Galeri
            </a>

            <!-- Share Buttons -->
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary" onclick="share()" title="Bagikan">
                    <i class="bi bi-share"></i>
                </button>
                <button class="btn btn-outline-info" onclick="copyLink()" title="Salin Link">
                    <i class="bi bi-link-45deg"></i>
                </button>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <!-- Media Section -->
            <div class="position-relative">
                <?php if ($dok['tipe'] === 'foto'): ?>
                    <div class="media-container">
                        <img src="<?= base_url($dok['file_path']) ?>"
                             alt="<?= esc($dok['judul']) ?>"
                             class="w-100 media-content"
                             style="max-height: 600px; object-fit: cover;">
                    </div>
                <?php else: ?>
                    <div class="media-container bg-dark">
                        <video controls class="w-100 media-content" style="max-height: 600px; object-fit: contain;">
                            <source src="<?= base_url($dok['file_path']) ?>" type="video/mp4">
                            Browser Anda tidak mendukung video.
                        </video>
                    </div>
                <?php endif; ?>

                <!-- Overlay Elements -->
                <div class="position-absolute top-0 start-0 m-4">
                    <span class="badge bg-primary fs-6 px-3 py-2 shadow">
                        <i class="bi bi-tag me-1"></i>
                        <?= esc($dok['kategori_nama'] ?? 'Umum') ?>
                    </span>
                </div>

                <div class="position-absolute top-0 end-0 m-4">
                    <span class="badge bg-<?= $dok['tipe'] === 'foto' ? 'success' : 'warning' ?> fs-6 px-3 py-2 shadow">
                        <i class="bi bi-<?= $dok['tipe'] === 'foto' ? 'image' : 'play-circle' ?> me-1"></i>
                        <?= ucfirst($dok['tipe']) ?>
                    </span>
                </div>
            </div>

            <!-- Content Section -->
            <div class="card-body p-5">
                <!-- Title -->
                <h1 class="card-title display-5 fw-bold text-dark mb-4">
                    <?= esc($dok['judul']) ?>
                </h1>

                <!-- Meta Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center text-muted">
                            <i class="bi bi-calendar-event me-2 fs-5"></i>
                            <div>
                                <small class="d-block text-uppercase fw-semibold">Tanggal Upload</small>
                                <span class="fw-medium"><?= date('d F Y', strtotime($dok['tanggal_upload'])) ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center text-muted">
                            <i class="bi bi-person-circle me-2 fs-5"></i>
                            <div>
                                <small class="d-block text-uppercase fw-semibold">Diupload Oleh</small>
                                <span class="fw-medium">Administrator</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="description-section mb-5">
                    <h3 class="h4 fw-semibold mb-3 text-primary">
                        <i class="bi bi-file-text me-2"></i>Deskripsi
                    </h3>
                    <div class="description-content fs-5 lh-base text-dark">
                        <?= nl2br(esc($dok['deskripsi'])) ?>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= base_url('/galeri') ?>" class="btn btn-primary btn-lg">
                        <i class="bi bi-images me-2"></i>Lihat Galeri Lainnya
                    </a>
                    <button class="btn btn-outline-primary btn-lg" onclick="share()">
                        <i class="bi bi-share me-2"></i>Bagikan
                    </button>
                    <button class="btn btn-outline-success btn-lg" onclick="downloadMedia()">
                        <i class="bi bi-download me-2"></i>Download
                    </button>
                </div>
            </div>
        </div>

        <!-- Related Documents Section (Optional) -->
        <div class="mt-5">
            <h3 class="h4 fw-semibold mb-4 text-center">
                <i class="bi bi-images me-2"></i>Dokumentasi Terkait
            </h3>
            <div class="row">
                <!-- This could be populated with related documents from the same category -->
                <div class="col-12 text-center">
                    <p class="text-muted">Fitur dokumentasi terkait akan segera hadir</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.media-container {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.media-content {
    transition: transform 0.3s ease;
}

.media-content:hover {
    transform: scale(1.02);
}

.description-content {
    line-height: 1.8;
    text-align: justify;
}

.description-content p {
    margin-bottom: 1.5rem;
}

.badge {
    font-size: 0.85rem;
    font-weight: 600;
}

.btn {
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.card {
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.breadcrumb {
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(10px);
    border-radius: 10px;
    padding: 0.75rem 1rem;
}

@media (max-width: 768px) {
    .card-body {
        padding: 2rem !important;
    }

    .display-5 {
        font-size: 2rem;
    }

    .btn-lg {
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
    }
}
</style>

<script>
function share() {
    const title = '<?= esc($dok['judul']) ?>';
    const text = '<?= esc(substr($dok['deskripsi'], 0, 100)) ?>...';
    const url = window.location.href;

    if (navigator.share) {
        navigator.share({
            title: title,
            text: text,
            url: url
        }).catch(console.error);
    } else {
        // Fallback untuk browser yang tidak mendukung Web Share API
        copyToClipboard(url);
    }
}

function copyLink() {
    copyToClipboard(window.location.href);
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text)
        .then(() => {
            showNotification('Link berhasil disalin!', 'success');
        })
        .catch(() => {
            showNotification('Gagal menyalin link.', 'error');
        });
}

function downloadMedia() {
    const link = document.createElement('a');
    link.href = '<?= base_url($dok['file_path']) ?>';
    link.download = '<?= esc($dok['judul']) ?>.<?= pathinfo($dok['file_path'], PATHINFO_EXTENSION) ?>';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    showNotification('Download dimulai...', 'info');
}

function showNotification(message, type) {
    // Simple notification system
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        <i class="bi bi-${type === 'success' ? 'check-circle' : type === 'error' ? 'x-circle' : 'info-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}

// Add loading animation for media
document.addEventListener('DOMContentLoaded', function() {
    const mediaElements = document.querySelectorAll('.media-content');
    mediaElements.forEach(media => {
        media.addEventListener('load', function() {
            this.style.opacity = '1';
        });
        media.style.opacity = '0';
        media.style.transition = 'opacity 0.3s ease';
    });
});
</script>

<?= $this->endSection() ?>
