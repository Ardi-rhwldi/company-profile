<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-12 text-center">
            <h2 class="section-title">Shop Our Products</h2>
            <p class="text-muted">Temukan produk kecantikan terbaik dari Paragon</p>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar Kategori -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <a href="/shop" class="list-group-item list-group-item-action <?= !request()->getGet('category') ? 'active bg-primary text-white' : '' ?>">Semua Kategori</a>
                        <?php foreach($categories as $cat): ?>
                            <a href="/shop?category=<?= $cat['id'] ?>" class="list-group-item list-group-item-action <?= request()->getGet('category') == $cat['id'] ? 'active bg-primary text-white' : '' ?>">
                                <?= esc($cat['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Daftar Produk -->
        <div class="col-md-9">
            <div class="row g-4">
                <?php foreach($products as $product): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 product-card shadow-sm border-0">
                        <a href="/shop/product/<?= esc($product['slug']) ?>">
                            <?php if($product['image']): ?>
                                <img src="/uploads/<?= esc($product['image']) ?>" class="card-img-top" alt="<?= esc($product['name']) ?>" style="height: 250px; object-fit: cover;">
                            <?php else: ?>
                                <div style="height:250px; background:#f8f9fa; display:flex; align-items:center; justify-content:center;">
                                    <i class="fas fa-box fa-3x text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </a>
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">
                                <a href="/shop/product/<?= esc($product['slug']) ?>" class="text-dark text-decoration-none"><?= esc($product['name']) ?></a>
                            </h5>
                            <p class="text-primary-custom fw-bold mb-2">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                            <div class="mb-3">
                                <span class="badge <?= $product['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>" style="font-size: 0.75rem;">Sisa Stok: <?= esc($product['stock']) ?></span>
                            </div>
                            <form action="/cart/add" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" class="btn btn-outline-primary w-100 rounded-pill" <?= $product['stock'] < 1 ? 'disabled' : '' ?>><i class="fas fa-cart-plus me-1"></i> Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if(empty($products)): ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h4>Produk tidak ditemukan</h4>
                    <p class="text-muted">Maaf, kategori ini belum memiliki produk aktif.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.product-card { transition: transform 0.3s, box-shadow 0.3s; }
.product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
</style>
