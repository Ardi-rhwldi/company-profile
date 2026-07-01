<?= view('frontend/layout/header', ['title' => $title, 'company' => $company]) ?>

<section style="background:linear-gradient(135deg,#0a2342,#1565C0); padding:80px 0;">
    <div class="container text-center text-white">
        <span class="badge mb-3 px-3 py-2" style="background:rgba(41,182,246,.2);color:#29B6F6;">Dokumentasi</span>
        <h1 class="fw-bold">Galeri Paragon</h1>
        <p class="opacity-75">Kegiatan, produk, fasilitas, dan pencapaian PT Paragon Technology and Innovation</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Filter Buttons -->
        <?php if (!empty($categories)): ?>
        <div class="text-center mb-4 d-flex flex-wrap justify-content-center gap-2">
            <button class="btn btn-primary px-4 filter-btn active" data-filter="all">Semua</button>
            <?php foreach ($categories as $cat): ?>
                <?php if (!empty($cat['category'])): ?>
                <button class="btn btn-outline-primary px-4 filter-btn" data-filter="<?= esc($cat['category']) ?>"><?= esc($cat['category']) ?></button>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="row g-3" id="gallery-grid">
            <?php foreach ($gallery as $item): ?>
            <div class="col-md-4 col-6 gallery-item" data-category="<?= esc($item['category'] ?? '') ?>">
                <div class="card overflow-hidden" style="height:260px; cursor:pointer;" data-bs-toggle="modal" data-bs-target="#galleryModal"
                     data-title="<?= esc($item['title']) ?>"
                     data-desc="<?= esc($item['description'] ?? '') ?>"
                     data-cat="<?= esc($item['category'] ?? '') ?>"
                     data-img="<?= !empty($item['image']) && file_exists(FCPATH . 'uploads/' . $item['image']) ? base_url('uploads/' . $item['image']) : '' ?>">
                    <?php if (!empty($item['image']) && file_exists(FCPATH . 'uploads/' . $item['image'])): ?>
                        <img src="<?= base_url('uploads/' . $item['image']) ?>" class="w-100 h-100" style="object-fit:cover;transition:transform .4s;" alt="<?= esc($item['title']) ?>">
                    <?php else: ?>
                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="background:linear-gradient(135deg,#1565C0,#42A5F5);">
                            <i class="fas fa-image fa-3x text-white mb-2 opacity-75"></i>
                            <p class="text-white mb-1 small px-3 text-center fw-semibold"><?= esc($item['title']) ?></p>
                            <?php if (!empty($item['category'])): ?>
                            <span class="px-2 py-1 rounded-pill small" style="background:rgba(255,255,255,.2);color:#fff;"><?= esc($item['category']) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <div class="card-img-overlay d-flex flex-column justify-content-end p-0" style="background:linear-gradient(transparent 40%,rgba(10,35,66,.85));">
                        <div class="p-3 text-white">
                            <h6 class="mb-1 fw-semibold"><?= esc($item['title']) ?></h6>
                            <?php if (!empty($item['category'])): ?>
                            <span class="px-2 py-1 rounded-pill small" style="background:rgba(41,182,246,.3);color:#29B6F6;"><?= esc($item['category']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 overflow-hidden">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold" id="modalTitle"></h5>
                    <span id="modalCat" class="badge-blue small"></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 mt-3">
                <img id="modalImg" src="" class="w-100" style="max-height:450px;object-fit:cover;" alt="">
                <div class="p-4">
                    <p id="modalDesc" class="text-muted mb-0 lh-lg"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('[data-bs-target="#galleryModal"]').forEach(el => {
    el.addEventListener('click', function() {
        document.getElementById('modalTitle').textContent = this.dataset.title;
        document.getElementById('modalDesc').textContent = this.dataset.desc;
        document.getElementById('modalCat').textContent = this.dataset.cat;
        const img = document.getElementById('modalImg');
        if (this.dataset.img) { img.src = this.dataset.img; img.style.display = 'block'; }
        else { img.style.display = 'none'; }
    });
});

document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.classList.remove('active', 'btn-primary');
            b.classList.add('btn-outline-primary');
        });
        this.classList.remove('btn-outline-primary');
        this.classList.add('active', 'btn-primary');
        const filter = this.dataset.filter;
        document.querySelectorAll('.gallery-item').forEach(item => {
            item.style.display = (filter === 'all' || item.dataset.category === filter) ? 'block' : 'none';
        });
    });
});
</script>

<?= view('frontend/layout/footer', ['company' => $company]) ?>
