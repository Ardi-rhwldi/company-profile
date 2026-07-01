<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-images mr-2"></i><?= esc($title) ?></h3>
    </div>
    <div class="card-body">
        <form action="<?= $item ? '/admin/gallery/update/' . $item['id'] : '/admin/gallery/store' ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
                <div class="form-group">
                <label>Judul <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="<?= esc($item['title'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="3"><?= esc($item['description'] ?? '') ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="category" class="form-control" value="<?= esc($item['category'] ?? '') ?>" placeholder="Contoh: Produk, Event, CSR">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="is_active" class="form-control">
                            <option value="1" <?= ($item['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>Aktif</option>
                            <option value="0" <?= ($item['is_active'] ?? 1) == 0 ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Gambar <?= $item ? '(kosongkan jika tidak ingin mengubah)' : '<span class="text-danger">*</span>' ?></label>
                <?php if (!empty($item['image']) && file_exists(FCPATH . 'uploads/' . $item['image'])): ?>
                    <div class="mb-2"><img src="<?= base_url('uploads/' . $item['image']) ?>" height="100" alt="img"></div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control-file" accept="image/*" <?= !$item ? 'required' : '' ?>>
            </div>
            <a href="/admin/gallery" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i>Kembali</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i>Simpan</button>
        </form>
    </div>
</div>
