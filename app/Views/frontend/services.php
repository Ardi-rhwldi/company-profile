<?= view('frontend/layout/header', ['title' => $title, 'company' => $company]) ?>

<section style="background:linear-gradient(135deg,#0a2342,#1565C0); padding:80px 0;">
    <div class="container text-center text-white">
        <span class="badge mb-3 px-3 py-2" style="background:rgba(41,182,246,.2);color:#29B6F6;">Portfolio Brand</span>
        <h1 class="fw-bold">Produk & Layanan</h1>
        <p class="opacity-75">Brand dan layanan unggulan PT Paragon Technology and Innovation</p>
    </div>
</section>

<!-- Brand Highlight -->
<section class="py-5 bg-soft-blue">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-blue mb-2 d-inline-block">Brand Halal</span>
            <h2 class="section-title">Brand Unggulan Paragon</h2>
            <p class="text-muted">Setiap brand dirancang untuk memenuhi kebutuhan kecantikan yang berbeda</p>
        </div>
        <div class="row g-4">
            <?php foreach ($services as $service): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <?php if (!empty($service['image']) && file_exists(FCPATH . 'uploads/' . $service['image'])): ?>
                        <img src="<?= base_url('uploads/' . $service['image']) ?>" class="card-img-top" style="height:200px;object-fit:cover;" alt="<?= esc($service['title']) ?>">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center" style="height:180px;background:linear-gradient(135deg,#E3F2FD,#BBDEFB);">
                            <i class="<?= esc($service['icon'] ?? 'fas fa-star') ?> fa-4x" style="color:#1565C0;opacity:.6;"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-circle me-3" style="width:40px;height:40px;">
                                <i class="<?= esc($service['icon'] ?? 'fas fa-star') ?> text-white small"></i>
                            </div>
                            <h5 class="card-title mb-0 fw-bold"><?= esc($service['title']) ?></h5>
                        </div>
                        <p class="card-text text-muted small lh-lg"><?= nl2br(esc($service['description'])) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Keunggulan -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-blue mb-2 d-inline-block">Mengapa Paragon</span>
            <h2 class="section-title">Keunggulan Produk Kami</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-6 text-center">
                <div class="card p-4 h-100">
                    <i class="fas fa-mosque fa-2x mb-3" style="color:#1565C0;"></i>
                    <h6 class="fw-bold">100% Halal</h6>
                    <p class="text-muted small mb-0">Bersertifikat LPPOM MUI</p>
                </div>
            </div>
            <div class="col-md-3 col-6 text-center">
                <div class="card p-4 h-100">
                    <i class="fas fa-flask fa-2x mb-3" style="color:#1565C0;"></i>
                    <h6 class="fw-bold">Berbasis Sains</h6>
                    <p class="text-muted small mb-0">Formula dikembangkan di R&D Center terbesar SE Asia</p>
                </div>
            </div>
            <div class="col-md-3 col-6 text-center">
                <div class="card p-4 h-100">
                    <i class="fas fa-paw fa-2x mb-3" style="color:#1565C0;"></i>
                    <h6 class="fw-bold">Cruelty-Free</h6>
                    <p class="text-muted small mb-0">Tidak diuji pada hewan</p>
                </div>
            </div>
            <div class="col-md-3 col-6 text-center">
                <div class="card p-4 h-100">
                    <i class="fas fa-leaf fa-2x mb-3" style="color:#1565C0;"></i>
                    <h6 class="fw-bold">Eco-Friendly</h6>
                    <p class="text-muted small mb-0">Bahan baku berkelanjutan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('frontend/layout/footer', ['company' => $company]) ?>
