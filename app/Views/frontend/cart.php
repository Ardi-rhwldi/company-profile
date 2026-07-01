<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Keranjang Belanja</h2>
        </div>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0 align-middle">
                            <thead class="bg-light text-muted">
                                <tr>
                                    <th class="ps-4 py-3">Produk</th>
                                    <th class="py-3">Harga</th>
                                    <th class="py-3">Qty</th>
                                    <th class="py-3">Subtotal</th>
                                    <th class="pe-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($cart)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted mb-3"><i class="fas fa-shopping-cart fa-3x"></i></div>
                                        <h5>Keranjang Anda Kosong</h5>
                                        <p>Silakan lihat produk kami dan mulai berbelanja.</p>
                                        <a href="/shop" class="btn btn-primary rounded-pill mt-2 px-4">Belanja Sekarang</a>
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($cart as $item): ?>
                                    <tr class="border-bottom">
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <?php if($item['image']): ?>
                                                    <img src="/uploads/<?= esc($item['image']) ?>" alt="<?= esc($item['name']) ?>" class="rounded" style="width:60px; height:60px; object-fit:cover;">
                                                <?php else: ?>
                                                    <div style="width:60px; height:60px; background:#f8f9fa; border-radius:5px; display:flex; align-items:center; justify-content:center;">
                                                        <i class="fas fa-box text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="ms-3">
                                                    <h6 class="mb-0 fw-bold"><?= esc($item['name']) ?></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                        <td class="py-3"><?= $item['qty'] ?></td>
                                        <td class="py-3 fw-bold">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                                        <td class="pe-4 py-3 text-end">
                                            <a href="/cart/remove/<?= $item['id'] ?>" class="text-danger btn btn-sm btn-light rounded-circle" data-bs-toggle="tooltip" title="Hapus Item"><i class="fas fa-times"></i></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php if(!empty($cart)): ?>
                <div class="card-footer bg-white border-0 py-3 ps-4">
                    <a href="/cart/clear" class="text-danger text-decoration-none" onclick="return confirm('Kosongkan keranjang?');"><i class="fas fa-trash me-1"></i> Kosongkan Keranjang</a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-4">Ringkasan Belanja</h5>
                    
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Total Item</span>
                        <span><?= count($cart) ?> Item</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-4 border-bottom pb-4">
                        <span class="fw-bold fs-5">Total Harga</span>
                        <span class="fw-bold fs-5 text-primary-custom">Rp <?= number_format($total ?? 0, 0, ',', '.') ?></span>
                    </div>

                    <div class="d-grid gap-2">
                        <?php if(empty($cart)): ?>
                            <button class="btn btn-primary rounded-pill py-2" disabled>Lanjut Checkout</button>
                        <?php else: ?>
                            <a href="/checkout" class="btn btn-primary rounded-pill py-2 shadow-sm fw-bold">Lanjut Checkout <i class="fas fa-arrow-right ms-2"></i></a>
                        <?php endif; ?>
                        <a href="/shop" class="btn btn-outline-secondary rounded-pill py-2">Lanjut Belanja</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
