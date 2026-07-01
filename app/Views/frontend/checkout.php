<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h2 class="section-title">Checkout</h2>
            <p class="text-muted">Selesaikan pesanan Anda</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-2">Informasi Pengiriman</h5>
                    
                    <form action="/checkout/process" method="post" id="checkout-form">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="<?= esc(session()->get('customer_name')) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Email</label>
                            <input type="email" class="form-control" value="<?= esc(session()->get('customer_email')) ?>" readonly disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="phone" class="form-control" placeholder="Contoh: 08123456789" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Alamat Lengkap Pengiriman</label>
                            <textarea name="address" class="form-control" rows="4" placeholder="Alamat rumah, jalan, RT/RW, Kecamatan, Kota, Provinsi, Kode Pos" required></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">Catatan Pesanan (Opsional)</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Pesan untuk penjual"></textarea>
                        </div>
                        
                        <!-- Submit via button in order summary -->
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-2">Pesanan Anda</h5>
                    
                    <ul class="list-group list-group-flush mb-4">
                        <?php foreach($cart as $item): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between lh-sm">
                            <div>
                                <h6 class="my-0"><?= esc($item['name']) ?></h6>
                                <small class="text-muted"><?= $item['qty'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></small>
                            </div>
                            <span class="text-muted">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                        </li>
                        <?php endforeach; ?>
                        
                        <li class="list-group-item px-0 d-flex justify-content-between mt-3 border-top pt-3">
                            <span class="fw-bold fs-5">Total</span>
                            <strong class="fs-5 text-primary-custom">Rp <?= number_format($total, 0, ',', '.') ?></strong>
                        </li>
                    </ul>

                    <button type="button" onclick="document.getElementById('checkout-form').submit();" class="btn btn-primary w-100 rounded-pill py-3 fw-bold fs-6 shadow">
                        <i class="fas fa-lock me-2"></i> Bayar Sekarang
                    </button>
                    
                    <p class="text-center text-muted small mt-3 mb-0">
                        <i class="fas fa-shield-alt text-success me-1"></i> Pembayaran aman didukung oleh Midtrans
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
