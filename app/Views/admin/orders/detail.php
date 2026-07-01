<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title">Item Pesanan</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($details as $item): ?>
                        <tr>
                            <td><?= esc($item['product_name']) ?></td>
                            <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                            <td><?= $item['qty'] ?></td>
                            <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-right">Total Keseluruhan:</th>
                            <th>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info">
                <h3 class="card-title">Informasi Pelanggan</h3>
            </div>
            <div class="card-body">
                <p><strong>Nama:</strong> <?= esc($order['customer_name']) ?></p>
                <p><strong>Telepon:</strong> <?= esc($order['customer_phone']) ?></p>
                <p><strong>Alamat:</strong> <?= nl2br(esc($order['customer_address'])) ?></p>
                <?php if($order['notes']): ?>
                    <hr>
                    <p><strong>Catatan:</strong><br><?= nl2br(esc($order['notes'])) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-warning">
                <h3 class="card-title">Update Status</h3>
            </div>
            <div class="card-body">
                <form action="/admin/orders/update_status/<?= $order['id'] ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <select name="status" class="form-control">
                            <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="processed" <?= $order['status'] == 'processed' ? 'selected' : '' ?>>Diproses</option>
                            <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>Selesai</option>
                            <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Simpan Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="mb-3">
    <a href="/admin/orders" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>
