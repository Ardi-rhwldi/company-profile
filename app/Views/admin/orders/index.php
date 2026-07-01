<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Pesanan</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                <tr>
                    <td><strong>#<?= esc($order['order_no']) ?></strong></td>
                    <td><?= esc($order['customer_name']) ?></td>
                    <td>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
                    <td>
                        <?php
                            $badge = 'badge-secondary';
                            if($order['status'] == 'pending') $badge = 'badge-warning';
                            if($order['status'] == 'processed') $badge = 'badge-info';
                            if($order['status'] == 'completed') $badge = 'badge-success';
                            if($order['status'] == 'cancelled') $badge = 'badge-danger';
                        ?>
                        <span class="badge <?= $badge ?>"><?= strtoupper($order['status']) ?></span>
                    </td>
                    <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                    <td>
                        <a href="/admin/orders/detail/<?= $order['id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> Detail</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($orders)): ?>
                <tr><td colspan="6" class="text-center">Belum ada pesanan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
