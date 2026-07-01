<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="section-title">Pesanan Saya</h2>
            <p class="text-muted">Riwayat transaksi Anda</p>
        </div>
    </div>

    <?php if(request()->getGet('payment') == 'success'): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Pembayaran berhasil! Terima kasih atas pesanan Anda.</div>
    <?php endif; ?>
    <?php if(request()->getGet('payment') == 'pending'): ?>
    <div class="alert alert-warning"><i class="fas fa-clock me-2"></i>Menunggu penyelesaian pembayaran. Silakan selesaikan pembayaran Anda.</div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light text-muted">
                                <tr>
                                    <th class="ps-4 py-3">No. Pesanan</th>
                                    <th class="py-3">Tanggal</th>
                                    <th class="py-3">Total</th>
                                    <th class="py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($orders)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="fas fa-receipt fa-3x mb-3"></i><br>
                                        Belum ada pesanan.
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($orders as $order): ?>
                                    <tr class="border-bottom">
                                        <td class="ps-4 py-3 fw-bold">#<?= esc($order['order_no']) ?></td>
                                        <td class="py-3"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                                        <td class="py-3">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
                                        <td class="py-3">
                                            <?php
                                                $badge = 'bg-secondary';
                                                if($order['status'] == 'pending') $badge = 'bg-warning text-dark';
                                                if($order['status'] == 'processed') $badge = 'bg-info';
                                                if($order['status'] == 'completed') $badge = 'bg-success';
                                                if($order['status'] == 'cancelled') $badge = 'bg-danger';
                                            ?>
                                            <span class="badge rounded-pill <?= $badge ?> px-3 py-2"><?= strtoupper($order['status']) ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
