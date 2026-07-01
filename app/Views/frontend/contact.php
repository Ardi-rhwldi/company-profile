<?= view('frontend/layout/header', ['title' => $title, 'company' => $company]) ?>

<section style="background:linear-gradient(135deg,#0a2342,#1565C0); padding:80px 0;">
    <div class="container text-center text-white">
        <span class="badge mb-3 px-3 py-2" style="background:rgba(41,182,246,.2);color:#29B6F6;">Hubungi Kami</span>
        <h1 class="fw-bold">Kontak</h1>
        <p class="opacity-75">Kami siap membantu Anda</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <span class="badge-blue mb-2 d-inline-block">Informasi</span>
                <h3 class="fw-bold mb-4">Informasi Kontak</h3>

                <div class="d-flex mb-4">
                    <div class="icon-circle me-3 flex-shrink-0">
                        <i class="fas fa-map-marker-alt text-white"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Kantor Pusat</h6>
                        <p class="text-muted mb-0 small lh-lg"><?= nl2br(esc($company['address'] ?? '-')) ?></p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="icon-circle me-3 flex-shrink-0">
                        <i class="fas fa-envelope text-white"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Email</h6>
                        <a href="mailto:<?= esc($company['email'] ?? '') ?>" class="text-muted small"><?= esc($company['email'] ?? '-') ?></a>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="icon-circle me-3 flex-shrink-0">
                        <i class="fas fa-phone text-white"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Telepon</h6>
                        <p class="text-muted mb-0 small"><?= esc($company['phone'] ?? '-') ?></p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="icon-circle me-3 flex-shrink-0">
                        <i class="fas fa-globe text-white"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Website</h6>
                        <a href="https://paragon-innovation.com" target="_blank" class="text-muted small">paragon-innovation.com</a>
                    </div>
                </div>

                <!-- Google Maps -->
                <div class="rounded-3 overflow-hidden mt-4" style="border:3px solid #E3F2FD;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.0!2d106.7637!3d-6.2615!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f1b3b5cc0001%3A0x1234!2sJl.+Swadarma+Raya%2C+Jakarta+Selatan!5e0!3m2!1sid!2sid!4v1234567890"
                        width="100%" height="220" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card p-4 p-md-5">
                    <span class="badge-blue mb-2 d-inline-block">Pesan</span>
                    <h3 class="fw-bold mb-4">Kirim Pesan</h3>
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Nama Lengkap</label>
                                <input type="text" class="form-control" placeholder="Nama Anda">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Email</label>
                                <input type="email" class="form-control" placeholder="email@example.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Nomor Telepon</label>
                                <input type="tel" class="form-control" placeholder="+62 xxx xxxx xxxx">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Subjek</label>
                                <select class="form-select">
                                    <option>Informasi Produk</option>
                                    <option>Kerjasama Bisnis</option>
                                    <option>Distribusi</option>
                                    <option>CSR & Kemitraan</option>
                                    <option>Lainnya</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Pesan</label>
                                <textarea class="form-control" rows="5" placeholder="Tulis pesan Anda di sini..."></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-5 py-2">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Office Locations -->
<section class="py-5 bg-soft-blue">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-blue mb-2 d-inline-block">Lokasi</span>
            <h2 class="section-title">Jaringan Distribusi</h2>
            <p class="text-muted">41 pusat distribusi di Indonesia dan Malaysia</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <i class="fas fa-building fa-2x mb-3" style="color:#1565C0;"></i>
                    <h6 class="fw-bold">Kantor Pusat</h6>
                    <p class="text-muted small mb-0">Jl. Swadarma Raya, Kampung Baru IV No. 1, Jakarta Selatan 12250</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <i class="fas fa-industry fa-2x mb-3" style="color:#1565C0;"></i>
                    <h6 class="fw-bold">Pabrik Produksi</h6>
                    <p class="text-muted small mb-0">Fasilitas produksi GMP berkapasitas 135 juta unit/tahun di Jawa Barat</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <i class="fas fa-map-marked-alt fa-2x mb-3" style="color:#1565C0;"></i>
                    <h6 class="fw-bold">Distribusi Nasional</h6>
                    <p class="text-muted small mb-0">41 pusat distribusi tersebar di seluruh Indonesia dan Malaysia</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('frontend/layout/footer', ['company' => $company]) ?>
