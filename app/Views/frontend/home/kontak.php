<?= $this->extend('frontend/layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <h2 class="mb-4">Hubungi Kami</h2>
        <div class="row">
            <div class="col-lg-5 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h4><i class="bi bi-info-circle"></i> Informasi Kontak</h4>
                        <address>
                            <p><i class="bi bi-geo-alt"></i> <strong>Alamat:</strong><br>
                                Jl. Tjilik Riwut Km. 1, Palangka Raya, Kalimantan Tengah</p>
                            <p><i class="bi bi-telephone"></i> <strong>Telepon:</strong><br>
                                (0536) 123456</p>
                            <p><i class="bi bi-envelope"></i> <strong>Email:</strong><br>
                                <a href="mailto:info@poldakalteng.go.id">humas@poldakalteng.polri.go.id</a></p>
                        </address>
                        <hr>
                        <h5><i class="bi bi-clock"></i> Jam Operasional</h5>
                        <p>Senin - Jumat: 08.00 - 16.00 WIB</p>
                    </div>
                </div>
            </div>

                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h4><i class="bi bi-chat-left-dots"></i> Formulir Kontak</h4>
                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success">
                                    <i class="bi bi-check-circle"></i> Pesan Anda berhasil dikirim. Terima kasih!
                                </div>
                            <?php endif; ?>

                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="alert alert-danger">
                                    <i class="bi bi-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                                </div>
                            <?php endif; ?>

                            <form action="<?= base_url('/kontak/kirim') ?>" method="post" id="contactForm" novalidate>
                                <?= csrf_field() ?>

                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap *</label>
                                    <input type="text" name="nama" id="nama" class="form-control" 
                                           required minlength="2" maxlength="100"
                                           placeholder="Masukkan nama lengkap Anda">
                                    <div class="invalid-feedback">Harap masukkan nama lengkap yang valid (minimal 2 karakter)</div>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" name="email" id="email" class="form-control" 
                                           required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                                           placeholder="contoh@email.com">
                                    <div class="invalid-feedback">Harap masukkan alamat email yang valid</div>
                                </div>

                                <div class="mb-3">
                                    <label for="subjek" class="form-label">Subjek</label>
                                    <input type="text" name="subjek" id="subjek" class="form-control" 
                                           maxlength="200" placeholder="Subjek pesan (opsional)">
                                </div>

                                <div class="mb-3">
                                    <label for="pesan" class="form-label">Pesan *</label>
                                    <textarea name="pesan" id="pesan" class="form-control" rows="5" 
                                              required minlength="10" maxlength="1000"
                                              placeholder="Tulis pesan Anda di sini..."></textarea>
                                    <div class="invalid-feedback">Pesan harus minimal 10 karakter</div>
                                    <div class="form-text"><span id="charCount">0</span>/1000 karakter</div>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Kirim Pesan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            <!-- Google Maps -->
            <div class="row mt-5">
                <div class="col-12">
                    <h4><i class="bi bi-geo-alt"></i> Lokasi Kantor Polda Kalteng</h4>
                    <div id="map" style="width: 100%; height: 400px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Maps Script -->
<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD1234567890abcdefghijklmno&callback=initMap">
</script>

<script>
function initMap() {
    // Koordinat Polda Kalteng (Palangka Raya)
    const polda = { lat: -2.210955, lng: 113.903175 };

    // Buat peta
    const map = new google.maps.Map(document.getElementById("map"), {
        zoom: 15,
        center: polda,
        mapTypeControl: true,
        streetViewControl: true,
        fullscreenControl: true,
        styles: [
            { elementType: 'geometry', stylers: [{ color: '#f5f5f5' }] },
            { elementType: 'labels.text.stroke', stylers: [{ color: '#f5f5f5' }] },
            { elementType: 'labels.text.fill', stylers: [{ color: '#333' }] },
            {
                featureType: 'administrative',
                elementType: 'geometry.fill',
                stylers: [{ color: '#d9d9d9' }]
            },
            {
                featureType: 'poi',
                elementType: 'geometry',
                stylers: [{ color: '#eeeeee' }]
            },
            {
                featureType: 'road.arterial',
                elementType: 'geometry',
                stylers: [{ color: '#fdfcf8' }]
            },
            {
                featureType: 'water',
                elementType: 'geometry',
                stylers: [{ color: '#a0d3d3' }]
            }
        ]
    });

    // Tambahkan marker
    const marker = new google.maps.Marker({
        position: polda,
        map: map,
        title: "Polda Kalimantan Tengah",
        animation: google.maps.Animation.DROP
    });

    // Info window
    const infowindow = new google.maps.InfoWindow({
        content: `
            <div style="font-family: Arial, sans-serif; max-width: 200px;">
                <h6 style="margin: 0; color: #333;">Polda Kalimantan Tengah</h6>
                <p style="margin: 5px 0; font-size: 0.9em; color: #555;">
                    Jl. Tjilik Riwut KM. 5<br>
                    Palangka Raya, Kalteng
                </p>
                <a href="https://www.google.com/maps/dir/?api=1&destination=-2.210955,113.903175" 
                   target="_blank" 
                   style="color: #948979; text-decoration: none; font-size: 0.9em;">
                    🚗 Arahkan di Google Maps
                </a>
            </div>
        `
    });

    // Buka info window saat klik marker
    marker.addListener("click", () => {
        infowindow.open(map, marker);
    });
}
</script>

<script>
// Character counter for message textarea
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('pesan');
    const charCount = document.getElementById('charCount');
    
    if (textarea && charCount) {
        textarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length;
            
            if (length > 900) {
                charCount.style.color = '#dc3545';
            } else if (length > 800) {
                charCount.style.color = '#ffc107';
            } else {
                charCount.style.color = '#6c757d';
            }
        });
        
        // Initialize count
        charCount.textContent = textarea.value.length;
    }
    
    // Enhanced form validation
    const form = document.getElementById('contactForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
                
                // Show validation messages
                const inputs = this.querySelectorAll('input, textarea');
                inputs.forEach(input => {
                    if (!input.checkValidity()) {
                        input.classList.add('is-invalid');
                    }
                });
            }
            
            this.classList.add('was-validated');
        });
    }
});
</script>
<?= $this->endSection() ?>
