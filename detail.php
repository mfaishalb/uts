<?php
// session_start();
// File data_produk.php diasumsikan berisi array $produk dengan key ID
include 'inc/data_produk.php'; 

if (isset($_GET['id']) && isset($produk[$_GET['id']])) {
    $id = $_GET['id'];
    $_SESSION['id_produk'] = $id;
    $data = $produk[$id];
} else {
    echo "Produk tidak ditemukan.";
    exit();
}

include 'inc/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<div class="container product-detail-container">
    <div class="product-detail-layout">
        <div class="detail-image-wrapper">
            <img src="<?= htmlspecialchars($data['gambar']) ?>" alt="<?= htmlspecialchars($data['nama']) ?>">
        </div>

        <div class="detail-info-wrapper">
            <h2 class="detail-title"><?= htmlspecialchars($data['nama']) ?></h2>
            <p class="detail-price">Rp <?= number_format($data['harga'], 0, ',', '.') ?></p>
            
            <div class="detail-meta">
                <p>
                    <i class="fa-solid fa-location-dot"></i>
                    <strong>Asal Makanan:</strong> <?= htmlspecialchars($data['lokasi']) ?>
                </p>
                <p>
                    <i class="fa-solid fa-circle-info"></i>
                    <strong>Keterangan:</strong> <?= htmlspecialchars($data['keterangan']) ?>
                </p>
            </div>
            <br>
            <a href="pesan.php?id=<?= urlencode($id) ?>" class="btn-order-now">
                <i class="fa-solid fa-cash-register"></i> Pesan Sekarang
            </a>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>