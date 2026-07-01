<footer class="py-5 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <?php if (!empty($company['logo'])): ?>
                        <img src="<?= base_url('uploads/' . $company['logo']) ?>" height="36" alt="Logo">
                    <?php endif; ?>
                    <h5 class="mb-0">PT Paragon</h5>
                </div>
                <p class="small" style="color:#8aabcc;"><?= esc($company['tagline'] ?? '') ?></p>
                <p class="small" style="color:#8aabcc;">Perusahaan kecantikan halal terkemuka di Indonesia sejak 1985, melayani lebih dari 25 negara di seluruh dunia.</p>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="text-white mb-3 fw-semibold">Menu</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="/">Home</a></li>
                    <li class="mb-1"><a href="/about">Tentang Kami</a></li>
                    <li class="mb-1"><a href="/services">Produk</a></li>
                    <li class="mb-1"><a href="/gallery">Galeri</a></li>
                    <li class="mb-1"><a href="/contact">Kontak</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="text-white mb-3 fw-semibold">Brand Kami</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1" style="color:#8aabcc;"><i class="fas fa-star me-2" style="color:#29B6F6;"></i>Wardah</li>
                    <li class="mb-1" style="color:#8aabcc;"><i class="fas fa-paint-brush me-2" style="color:#29B6F6;"></i>Make Over</li>
                    <li class="mb-1" style="color:#8aabcc;"><i class="fas fa-heart me-2" style="color:#29B6F6;"></i>Emina</li>
                    <li class="mb-1" style="color:#8aabcc;"><i class="fas fa-user-tie me-2" style="color:#29B6F6;"></i>Kahf</li>
                    <li class="mb-1" style="color:#8aabcc;"><i class="fas fa-gem me-2" style="color:#29B6F6;"></i>Putri</li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="text-white mb-3 fw-semibold">Kontak</h6>
                <div class="small" style="color:#8aabcc;">
                    <p class="mb-2"><i class="fas fa-map-marker-alt me-2" style="color:#29B6F6;"></i><?= esc($company['address'] ?? '') ?></p>
                    <p class="mb-2"><i class="fas fa-envelope me-2" style="color:#29B6F6;"></i>
                        <a href="mailto:<?= esc($company['email'] ?? '') ?>"><?= esc($company['email'] ?? '') ?></a>
                    </p>
                    <p class="mb-2"><i class="fas fa-phone me-2" style="color:#29B6F6;"></i><?= esc($company['phone'] ?? '') ?></p>
                    <p class="mb-0"><i class="fas fa-globe me-2" style="color:#29B6F6;"></i>
                        <a href="https://paragon-innovation.com" target="_blank">paragon-innovation.com</a>
                    </p>
                </div>
            </div>
        </div>
        <hr class="footer-divider mt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <p class="mb-0 small" style="color:#8aabcc;">&copy; <?= date('Y') ?> PT Paragon Technology and Innovation. All Rights Reserved.</p>
            <p class="mb-0 small" style="color:#8aabcc;">Bersertifikat <span style="color:#29B6F6;">Halal MUI</span> &bull; Standar <span style="color:#29B6F6;">GMP</span> &bull; <span style="color:#29B6F6;">WIPO National Award</span></p>
        </div>
    </div>
</footer>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
