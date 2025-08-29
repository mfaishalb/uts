<?php
session_start();
include 'inc/koneksi.php';

// Hitung jumlah item di keranjang


$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

// Ambil data produk dari DB
$produk = [];
$result = mysqli_query($conn, "SELECT * FROM produk");
while ($row = mysqli_fetch_assoc($result)) {
    $produk[] = $row;

    if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TokoBiru - Belanja Online Masa Kini</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<header class="main-header">
    <div class="container">
        <a href="index.php" class="logo">Faishop</a>
        <div class="header-icons">
            <a href="keranjang.php" class="cart-icon">
                <i class="fa-solid fa-cart-shopping"></i>
                <?php if ($cart_count > 0): ?>
                    <span class="cart-badge"><?= $cart_count ?></span>
                <?php endif; ?>
            </a>
            <a href="profile.php" class="user-icon"><i class="fa-solid fa-user"></i></a>
        </div>
    </div>
</header>

<main class="container">
    <section class="hero-banner">
        <div class="hero-content">
            <h1>Promo Gajian Big Sale!</h1>
            <p>Diskon hingga 70% untuk semua produk. Jangan sampai ketinggalan!</p>
            <a href="#produk" class="btn btn-primary">Belanja Sekarang</a>
        </div>
    </section>

    <section class="product-section" id="produk">
        <h2 class="section-title">Produk Elektronik Terbaru</h2>

        <div class="product-grid">
            <?php foreach ($produk as $item): ?>
                <div class="product-card">
                    <img src="<?= $item['gambar'] ?>" alt="<?= $item['nama'] ?>">
                    <div class="product-info">
                        <h3 class="product-title"><?= $item['nama'] ?></h3>
                        <p class="product-price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                        <p class="product-location">
                            <i class="fa-solid fa-tag"></i> <?= $item['kategori'] ?>
                        </p>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem; padding: 1rem;">
                        <a href="detail.php?id=<?= $item['id'] ?>" class="btn btn-add-to-cart">Detail</a>
                       <a href="cart.php?action=add&id=<?= $item['id'] ?>" class="btn btn-add-to-cart">Tambah ke Keranjang</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<footer class="main-footer">
    <div class="container">
        <p>&copy; 2025 TokoBiru. Dibuat dengan <i class="fa-solid fa-heart"></i> oleh Gemini.</p>
    </div>
</footer>

<div id="notification-toast" class="toast">
    <i class="fa-solid fa-circle-check"></i> Produk berhasil ditambahkan!
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addToCartButtons = document.querySelectorAll('.btn-add-to-cart');
        const toast = document.getElementById('notification-toast');

        addToCartButtons.forEach(button => {
            button.addEventListener('click', function() {
                toast.classList.add('show');
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 3000);
            });
        });
    });
</script>

</body>
</html>
