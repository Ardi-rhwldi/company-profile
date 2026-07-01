<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Pesanan | Paragon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; }
        .payment-container { max-width: 600px; margin: 80px auto; background: #fff; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; padding: 40px; }
        .spinner { width: 60px; height: 60px; margin: 0 auto 20px; }
    </style>
    <!-- Midtrans Snap.js -->
    <?php if(getenv('MIDTRANS_IS_PRODUCTION') === 'true'): ?>
        <script src="https://app.midtrans.com/snap/snap.js" data-client-key="<?= esc($clientKey) ?>"></script>
    <?php else: ?>
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= esc($clientKey) ?>"></script>
    <?php endif; ?>
</head>
<body>

<div class="payment-container">
    <div class="spinner border border-primary border-4 rounded-circle border-top-0 spinner-border" role="status"></div>
    <h3 class="fw-bold mb-3">Menyiapkan Pembayaran...</h3>
    <p class="text-muted mb-4">Pesanan Anda: <strong>#<?= esc($orderNo) ?></strong></p>
    <p class="small text-muted">Jendela pembayaran akan segera muncul. Harap jangan menutup halaman ini.</p>
    
    <div id="payment-actions" class="mt-4" style="display:none;">
        <button id="pay-button" class="btn btn-primary rounded-pill px-4 me-2">Tampilkan Pembayaran Lagi</button>
        <a href="/customer/orders" class="btn btn-outline-secondary rounded-pill px-4">Cek Status Pesanan</a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var snapToken = "<?= esc($snapToken) ?>";
    
    function triggerSnap() {
        snap.pay(snapToken, {
            onSuccess: function(result){
                window.location.href = '/customer/orders?payment=success';
            },
            onPending: function(result){
                window.location.href = '/customer/orders?payment=pending';
            },
            onError: function(result){
                window.location.href = '/customer/orders?payment=error';
            },
            onClose: function(){
                document.getElementById('payment-actions').style.display = 'block';
                document.querySelector('.spinner').style.display = 'none';
                document.querySelector('h3').innerText = 'Menunggu Pembayaran';
            }
        });
    }

    // Auto trigger on load
    setTimeout(triggerSnap, 1000);

    // Re-trigger button
    document.getElementById('pay-button').onclick = function(){
        triggerSnap();
    };
});
</script>

</body>
</html>
