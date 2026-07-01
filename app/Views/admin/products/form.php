<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title"><?= esc($title) ?></h3>
    </div>
    <form action="/admin/products/<?= $product ? 'update/'.$product['id'] : 'store' ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="name" class="form-control" value="<?= esc($product['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" value="<?= esc($product['price'] ?? '0') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stock" class="form-control" value="<?= esc($product['stock'] ?? '0') ?>" required min="0">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1" <?= ($product['status'] ?? 1) == 1 ? 'selected' : '' ?>>Aktif</option>
                            <option value="0" <?= ($product['status'] ?? 1) == 0 ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Deskripsi Singkat</label>
                        <textarea name="short_description" class="form-control" rows="2"><?= esc($product['short_description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Lengkap</label>
                        <textarea name="description" class="form-control" rows="5"><?= esc($product['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Gambar Produk</label>
                        <input type="file" name="image" class="form-control-file" accept="image/*">
                        <?php if(!empty($product['image'])): ?>
                            <div class="mt-2">
                                <img src="/uploads/<?= esc($product['image']) ?>" alt="img" style="max-height: 100px;">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="/admin/products" class="btn btn-default">Batal</a>
        </div>
    </form>
</div>
