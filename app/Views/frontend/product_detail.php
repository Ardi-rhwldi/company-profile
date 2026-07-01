<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/shop">Shop</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row mt-4">
        <!-- Product Image -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <?php if($product['image']): ?>
                    <img src="/uploads/<?= esc($product['image']) ?>" class="img-fluid w-100" alt="<?= esc($product['name']) ?>" style="max-height: 500px; object-fit: contain; background: #f8f9fa;">
                <?php else: ?>
                    <div style="height:400px; background:#f8f9fa; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-box fa-5x text-muted"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-md-6">
            <h1 class="fw-bold mb-2"><?= esc($product['name']) ?></h1>
            <h3 class="text-primary-custom fw-bold mb-4">Rp <?= number_format($product['price'], 0, ',', '.') ?></h3>
            
            <div class="mb-4">
                <p class="text-muted"><?= nl2br(esc($product['short_description'])) ?></p>
            </div>

            <hr>

            <form action="/cart/add" method="post" class="mt-4">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <div class="mb-3">
                    <span class="badge <?= $product['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>">Sisa Stok: <?= esc($product['stock']) ?></span>
                </div>
                <div class="d-flex align-items-center mb-4">
                    <label class="me-3 fw-bold">Kuantitas:</label>
                    <input type="number" name="qty" value="1" min="1" max="<?= esc($product['stock']) ?>" class="form-control text-center" style="width: 80px; border-radius: 20px;" <?= $product['stock'] < 1 ? 'disabled' : '' ?>>
                </div>
                <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow" <?= $product['stock'] < 1 ? 'disabled' : '' ?>><i class="fas fa-cart-plus me-2"></i> Tambahkan ke Keranjang</button>
            </form>

            <div class="mt-5">
                <h5 class="fw-bold mb-3">Deskripsi Produk</h5>
                <div class="text-muted">
                    <?= nl2br(esc($product['description'])) ?>
                </div>
            </div>
        </div>
    </div>

    <?php if(!empty($related)): ?>
    <div class="row mt-5 pt-5 border-top">
        <div class="col-12 mb-4">
            <h3 class="fw-bold">Produk Terkait</h3>
        </div>
        <?php foreach($related as $rel): ?>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 product-card shadow-sm border-0">
                <a href="/shop/product/<?= esc($rel['slug']) ?>">
                    <?php if($rel['image']): ?>
                        <img src="/uploads/<?= esc($rel['image']) ?>" class="card-img-top" alt="<?= esc($rel['name']) ?>" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div style="height:200px; background:#f8f9fa; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-box fa-2x text-muted"></i>
                        </div>
                    <?php endif; ?>
                </a>
                <div class="card-body text-center">
                    <h6 class="card-title fw-bold text-truncate"><a href="/shop/product/<?= esc($rel['slug']) ?>" class="text-dark text-decoration-none"><?= esc($rel['name']) ?></a></h6>
                    <p class="text-primary-custom fw-bold mb-0">Rp <?= number_format($rel['price'], 0, ',', '.') ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<style>
.product-card { transition: transform 0.3s; }
.product-card:hover { transform: translateY(-5px); }
</style>
