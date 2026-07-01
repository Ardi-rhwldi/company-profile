<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Produk</h3>
        <div class="card-tools">
            <a href="/admin/products/create" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Produk</a>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $product): ?>
                <tr>
                    <td>
                        <?php if($product['image']): ?>
                            <img src="/uploads/<?= esc($product['image']) ?>" alt="img" style="width:50px; height:50px; object-fit:cover; border-radius:5px;">
                        <?php else: ?>
                            <div style="width:50px; height:50px; background:#ddd; border-radius:5px; display:flex; align-items:center; justify-content:center;"><i class="fas fa-box text-muted"></i></div>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($product['name']) ?></td>
                    <td><?= esc($product['category_name'] ?? '-') ?></td>
                    <td>Rp <?= number_format($product['price'], 0, ',', '.') ?></td>
                    <td><?= esc($product['stock']) ?></td>
                    <td>
                        <?php if($product['status'] == 1): ?>
                            <span class="badge badge-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="/admin/products/edit/<?= $product['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <a href="/admin/products/delete/<?= $product['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?');"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($products)): ?>
                <tr><td colspan="7" class="text-center">Belum ada produk.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
