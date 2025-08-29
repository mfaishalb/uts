<?php
session_start();
include 'inc/header.php';

// Di sini Anda bisa menambahkan logika untuk membersihkan session keranjang
// unset($_SESSION['cart']); 
?>

<main class="login-page-wrapper" style="min-height: calc(100vh - 200px);">
    <div class="order-success-card">
        
        <div class="success-icon-wrapper">
            <i class="fas fa-check-circle"></i>
        </div>

        <h2>Terima Kasih Atas Pesanan Anda!</h2>
        
        <p>
            Pesanan Anda telah berhasil kami terima dan akan segera kami proses. 
            Anda dapat melihat detail pesanan Anda di halaman riwayat.
        </p>

        <div class="success-actions">
            <a href="produk.php" class="btn btn-secondary">
                <i class="fas fa-shopping-bag"></i> Lanjut Belanja
            </a>
            <a href="history.php" class="btn btn-primary">
                <i class="fas fa-receipt"></i> Lihat Riwayat Pesanan
            </a>
        </div>

    </div>
</main>

<?php include 'inc/footer.php'; ?>