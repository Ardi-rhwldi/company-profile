<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-box mr-2"></i><?= esc($title) ?></h3>
    </div>
    <div class="card-body">
        <form action="<?= $service ? '/admin/services/update/' . $service['id'] : '/admin/services/store' ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
                <div class="form-group">
                <label>Judul <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="<?= esc($service['title'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="4"><?= esc($service['description'] ?? '') ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Icon (Font Awesome class)</label>
                        <input type="text" name="icon" class="form-control" value="<?= esc($service['icon'] ?? 'fas fa-star') ?>" placeholder="fas fa-star">
                        <small class="text-muted">Contoh: fas fa-star, fas fa-box, fas fa-heart</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Urutan Tampil</label>
                        <input type="number" name="sort_order" class="form-control" value="<?= esc($service['sort_order'] ?? 0) ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="is_active" class="form-control">
                            <option value="1" <?= ($service['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>Aktif</option>
                            <option value="0" <?= ($service['is_active'] ?? 1) == 0 ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Gambar (opsional)</label>
                <?php if (!empty($service['image'])): ?>
                    <div class="mb-2"><img src="<?= base_url('uploads/' . $service['image']) ?>" height="80" alt="img"></div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control-file" accept="image/*">
            </div>
            <a href="/admin/services" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i>Kembali</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i>Simpan</button>
        </form>
    </div>
</div>
