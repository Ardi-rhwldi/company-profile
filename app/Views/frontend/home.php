<?= view('frontend/layout/header', ['title' => $title, 'company' => $company]) ?>

<!-- Hero Section -->
<section style="background: linear-gradient(135deg, #0a2342 0%, #1565C0 60%, #1976D2 100%); min-height: 92vh; display:flex; align-items:center; position:relative; overflow:hidden;">
    <!-- Decorative circles -->
    <div style="position:absolute;top:-80px;right:-80px;width:400px;height:400px;border-radius:50%;background:rgba(66,165,245,.1);"></div>
    <div style="position:absolute;bottom:-100px;left:-60px;width:300px;height:300px;border-radius:50%;background:rgba(41,182,246,.08);"></div>

    <div class="container text-white py-5" style="position:relative;z-index:1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge mb-3 px-3 py-2" style="background:rgba(41,182,246,.2);color:#29B6F6;font-size:.85rem;border-radius:20px;">
                    <i class="fas fa-award me-1"></i> Perusahaan Kecantikan Halal Terkemuka Indonesia
                </span>
                <h1 class="display-4 fw-bold mb-3 lh-sm">
                    <?= esc($company['name'] ?? 'PT Paragon Technology and Innovation') ?>
                </h1>
                <p class="lead mb-2 fw-semibold" style="color:#29B6F6;"><?= esc($company['tagline'] ?? '') ?></p>
                <p class="mb-4 opacity-75" style="font-size:1rem;line-height:1.8;">
                    Sejak 1985, Paragon telah menjadi pelopor kecantikan halal di Indonesia dengan brand-brand unggulan yang dipercaya jutaan konsumen di lebih dari 25 negara.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="/about" class="btn btn-light btn-lg px-4 fw-semibold" style="color:#1565C0;">
                        <i class="fas fa-info-circle me-2"></i>Tentang Kami
                    </a>
                    <a href="/services" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-box me-2"></i>Produk Kami
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <?php if (!empty($company['logo'])): ?>
                    <img src="<?= base_url('uploads/' . $company['logo']) ?>" style="max-width:280px;filter:drop-shadow(0 20px 40px rgba(0,0,0,.3));" alt="Paragon Logo">
                <?php else: ?>
                    <div style="width:280px;height:280px;margin:auto;background:rgba(255,255,255,.05);border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,.1);">
                        <i class="fas fa-gem" style="font-size:100px;color:rgba(255,255,255,.3);"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5" style="background:#fff;">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <div class="p-4 rounded-3" style="background:#E3F2FD;">
                    <h2 class="fw-bold mb-1" style="color:#1565C0;">40+</h2>
                    <p class="text-muted mb-0 small fw-semibold">Tahun Berpengalaman</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-4 rounded-3" style="background:#E3F2FD;">
                    <h2 class="fw-bold mb-1" style="color:#1565C0;">12.000+</h2>
                    <p class="text-muted mb-0 small fw-semibold">Karyawan</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-4 rounded-3" style="background:#E3F2FD;">
                    <h2 class="fw-bold mb-1" style="color:#1565C0;">25+</h2>
                    <p class="text-muted mb-0 small fw-semibold">Negara Ekspor</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-4 rounded-3" style="background:#E3F2FD;">
                    <h2 class="fw-bold mb-1" style="color:#1565C0;">135 Juta+</h2>
                    <p class="text-muted mb-0 small fw-semibold">Unit Produksi/Tahun</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview -->
<section class="py-5 bg-soft-blue">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-blue mb-2 d-inline-block">Brand & Layanan</span>
            <h2 class="section-title">Produk & Layanan Kami</h2>
            <p class="text-muted">Rangkaian brand halal unggulan Paragon yang dipercaya jutaan konsumen</p>
        </div>
        <div class="row g-4">
            <?php foreach (array_slice($services, 0, 3) as $service): ?>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="icon-circle mx-auto mb-3">
                        <i class="<?= esc($service['icon'] ?? 'fas fa-star') ?> text-white fa-lg"></i>
                    </div>
                    <h5 class="fw-bold mb-2"><?= esc($service['title']) ?></h5>
                    <p class="text-muted small"><?= esc(substr($service['description'], 0, 130)) ?>...</p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/services" class="btn btn-primary px-5">Lihat Semua Produk <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>

<!-- About Snippet -->
<section class="py-5" style="background:#fff;">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge-blue mb-2 d-inline-block">Tentang Paragon</span>
                <h2 class="section-title text-start">Pelopor Kecantikan Halal Indonesia</h2>
                <p class="text-muted mb-3">Didirikan pada 1985 oleh Nurhayati Subakat dengan nama PT Pusaka Tradisi Ibu, Paragon telah bertransformasi menjadi salah satu perusahaan kecantikan terbesar di Asia Tenggara.</p>
                <p class="text-muted mb-4">Dengan Paragon Research and Innovation Center — salah satu pusat R&D kecantikan terbesar di Asia Tenggara — Paragon terus berinovasi menghadirkan produk halal berkualitas dunia.</p>
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle" style="color:#1565C0;"></i>
                            <span class="small fw-semibold">Sertifikat Halal MUI</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle" style="color:#1565C0;"></i>
                            <span class="small fw-semibold">Standar GMP</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle" style="color:#1565C0;"></i>
                            <span class="small fw-semibold">WIPO National Award</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle" style="color:#1565C0;"></i>
                            <span class="small fw-semibold">41 Pusat Distribusi</span>
                        </div>
                    </div>
                </div>
                <a href="/about" class="btn btn-primary px-4">Selengkapnya <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card p-3 text-center h-100">
                            <i class="fas fa-flask fa-2x mb-2" style="color:#1565C0;"></i>
                            <h6 class="fw-bold mb-1">R&D Center</h6>
                            <p class="text-muted small mb-0">Terbesar di Asia Tenggara</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card p-3 text-center h-100">
                            <i class="fas fa-globe fa-2x mb-2" style="color:#1565C0;"></i>
                            <h6 class="fw-bold mb-1">Global Reach</h6>
                            <p class="text-muted small mb-0">Hadir di 25+ negara</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card p-3 text-center h-100">
                            <i class="fas fa-award fa-2x mb-2" style="color:#1565C0;"></i>
                            <h6 class="fw-bold mb-1">Penghargaan</h6>
                            <p class="text-muted small mb-0">LPPOM MUI Halal Award 2023</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card p-3 text-center h-100">
                            <i class="fas fa-leaf fa-2x mb-2" style="color:#1565C0;"></i>
                            <h6 class="fw-bold mb-1">Sustainability</h6>
                            <p class="text-muted small mb-0">Cruelty-free & eco-friendly</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Preview -->
<section class="py-5 bg-soft-blue">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-blue mb-2 d-inline-block">Galeri</span>
            <h2 class="section-title">Dokumentasi Paragon</h2>
            <p class="text-muted">Kegiatan, produk, dan pencapaian PT Paragon Technology and Innovation</p>
        </div>
        <div class="row g-3">
            <?php foreach ($gallery as $item): ?>
            <div class="col-md-4 col-6">
                <div class="card overflow-hidden" style="height:220px;">
                    <?php if (!empty($item['image']) && file_exists(FCPATH . 'uploads/' . $item['image'])): ?>
                        <img src="<?= base_url('uploads/' . $item['image']) ?>" class="w-100 h-100" style="object-fit:cover;" alt="<?= esc($item['title']) ?>">
                    <?php else: ?>
                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="background:linear-gradient(135deg,#1565C0,#42A5F5);">
                            <i class="fas fa-image fa-2x text-white mb-2 opacity-75"></i>
                            <p class="text-white mb-0 small px-3 text-center fw-semibold"><?= esc($item['title']) ?></p>
                            <?php if (!empty($item['category'])): ?>
                            <span class="mt-1 px-2 py-1 rounded-pill small" style="background:rgba(255,255,255,.2);color:#fff;"><?= esc($item['category']) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <div class="card-img-overlay d-flex align-items-end p-0" style="background:linear-gradient(transparent,rgba(10,35,66,.75));">
                        <div class="p-3 text-white w-100">
                            <h6 class="mb-0 small fw-semibold"><?= esc($item['title']) ?></h6>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/gallery" class="btn btn-primary px-5">Lihat Semua Galeri <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background:linear-gradient(135deg,#0a2342,#1565C0);">
    <div class="container text-center text-white py-3">
        <h2 class="fw-bold mb-3">Hubungi Kami</h2>
        <p class="mb-4 opacity-75 mx-auto" style="max-width:500px;">Kami siap membantu Anda. Jangan ragu untuk menghubungi tim Paragon.</p>
        <a href="/contact" class="btn btn-light btn-lg px-5 fw-semibold" style="color:#1565C0;">
            <i class="fas fa-envelope me-2"></i>Kontak Sekarang
        </a>
    </div>
</section>

<?= view('frontend/layout/footer', ['company' => $company]) ?>
