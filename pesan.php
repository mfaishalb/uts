<?php
// Jangan session_start lagi karena sudah ada di header.php


if (isset($_GET['id']) && isset($produk[$_GET['id']])) {
    $id = $_GET['id'];
    $_SESSION['id_produk'] = $id;
    $data = $produk[$id];
} elseif (isset($_SESSION['id_produk']) && isset($produk[$_SESSION['id_produk']])) {
    $id = $_SESSION['id_produk'];
    $data = $produk[$id];
} else {
    echo "Produk tidak ditemukan.";
    exit();
}

include 'inc/header.php';

// Proses Tambah ke Keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_cart'])) {
    $jumlah = max(1, intval($_POST['jumlah']));

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['jumlah'] += $jumlah;
    } else {
        $_SESSION['cart'][$id] = [
            'nama' => $data['nama'],
            'harga' => $data['harga'],
            'jumlah' => $jumlah
        ];
    }

    header("Location: cart.php");
    exit();

    if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
}
?>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<div class="login-page-wrapper"> 
    <div class="order-card">
        <h2 class="login-title">Tambah ke Keranjang</h2>
        
        <div class="order-product-info">
            <p><strong>Nama Produk:</strong><br><?= htmlspecialchars($data['nama']) ?></p>
            <p><strong>Harga Satuan:</strong><br>Rp <?= number_format($data['harga'], 0, ',', '.') ?></p>
        </div>

        <form method="POST">
            <div class="form-group">
                <label for="jumlah">Jumlah:</label>
                <input type="number" name="jumlah" id="jumlah" min="1" value="1" required>
            </div>

            <div class="form-group" style="margin-top: 1.5rem;">
                <input type="submit" name="tambah_cart" value="Tambah ke Keranjang" class="btn-login">
            </div>
             <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        </form>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
