<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title"><?= esc($title) ?></h3>
    </div>
    <form action="/admin/categories/<?= $category ? 'update/'.$category['id'] : 'store' ?>" method="post">
        <?= csrf_field() ?>
        <div class="card-body">
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="name" class="form-control" value="<?= esc($category['name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="3"><?= esc($category['description'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" <?= ($category['status'] ?? 1) == 1 ? 'selected' : '' ?>>Aktif</option>
                    <option value="0" <?= ($category['status'] ?? 1) == 0 ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="/admin/categories" class="btn btn-default">Batal</a>
        </div>
    </form>
</div>
