<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title"><i class="fas fa-images mr-2"></i>Daftar Galeri</h3>
        <a href="/admin/gallery/create" class="btn btn-primary btn-sm">
            <i class="fas fa-plus mr-1"></i>Tambah Foto
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            <?php if (empty($gallery)): ?>
            <div class="col-12 text-center py-4">Belum ada foto galeri.</div>
            <?php else: ?>
            <?php foreach ($gallery as $item): ?>
            <div class="col-md-3 col-6 mb-3">
                <div class="card h-100">
                    <?php if (!empty($item['image']) && file_exists(FCPATH . 'uploads/' . $item['image'])): ?>
                        <img src="<?= base_url('uploads/' . $item['image']) ?>" class="card-img-top" style="height:150px;object-fit:cover;" alt="">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-secondary" style="height:150px;">
                            <i class="fas fa-image fa-3x text-white"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body p-2">
                        <p class="card-text small font-weight-bold mb-1"><?= esc($item['title']) ?></p>
                        <?php if (!empty($item['category'])): ?>
                        <span class="badge badge-info"><?= esc($item['category']) ?></span>
                        <?php endif; ?>
                        <?php if ($item['is_active']): ?>
                        <span class="badge badge-success">Aktif</span>
                        <?php else: ?>
                        <span class="badge badge-secondary">Nonaktif</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer p-2 d-flex gap-1">
                        <a href="/admin/gallery/edit/<?= $item['id'] ?>" class="btn btn-warning btn-xs flex-fill text-center"><i class="fas fa-edit"></i></a>
                        <a href="/admin/gallery/delete/<?= $item['id'] ?>" class="btn btn-danger btn-xs flex-fill text-center"
                           onclick="return confirm('Hapus foto ini?')"><i class="fas fa-trash"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
