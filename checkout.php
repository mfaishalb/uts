<?php
session_start();
include 'inc/koneksi.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user login
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id"));

// Ambil keranjang
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cart)) {
    header('Location: keranjang.php');
    exit;
}

// Hitung total belanja
$items = [];
$total = 0;
$ids = implode(',', array_keys($cart));
$result = mysqli_query($conn, "SELECT * FROM produk WHERE id IN ($ids)");

while ($row = mysqli_fetch_assoc($result)) {
    $row['qty'] = $cart[$row['id']];
    $row['subtotal'] = $row['qty'] * $row['harga'];
    $total += $row['subtotal'];
    $items[] = $row;
}

// Diskon jika barang > 3
$jumlahBarang = array_sum($cart);
$diskon = ($jumlahBarang > 3) ? 0.05 * $total : 0;
$grandTotal = $total - $diskon;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $hp = mysqli_real_escape_string($conn, $_POST['hp']);
    $tgl = date('Y-m-d H:i:s');

    // Insert pesanan
    mysqli_query($conn, "INSERT INTO pesanan (id_user, nama_pemesan, alamat, no_hp, total_harga, tanggal_pesan)
    VALUES ('$user_id', '{$user['nama']}', '$alamat', '$hp', '$grandTotal', '$tgl')") or die(mysqli_error($conn));

    $order_id = mysqli_insert_id($conn);

    // Insert detail
    foreach ($items as $item) {
        $pid = $item['id'];
        $qty = $item['qty'];
        $harga = $item['harga'];
        mysqli_query($conn, "INSERT INTO pesanan_detail (id_pesanan, id_produk, qty, harga_satuan)
        VALUES ('$order_id', '$pid', '$qty', '$harga')") or die(mysqli_error($conn));
    }

    unset($_SESSION['cart']);
    header('Location: order_success.php');
    exit;

   
}
 if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
 if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));}
?>
include 'inc/header.php';
?>

<div class="page-header-banner">
    <div class="container">
        <h1>Konfirmasi Pesanan</h1>
    </div>
</div>

<main class="container" style="padding-top: 3rem; padding-bottom: 3rem;">
    <form method="POST" class="checkout-layout">
        <div class="order-card">
            <h3>Alamat Pengiriman</h3>
            <div class="form-group">
                <label for="nama_pemesan">Nama Pemesan</label>
                <input type="text" id="nama_pemesan" value="<?= htmlspecialchars($user['nama']) ?>" disabled>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat Lengkap</label>
                <textarea name="alamat" id="alamat" rows="4" required placeholder="Contoh: Jln. Mawar No. 25, RT 01/RW 02, Kelurahan..."></textarea>
            </div>
            <div class="form-group">
                <label for="hp">No. Handphone (Aktif)</label>
                <input type="text" name="hp" id="hp" required placeholder="Contoh: 081234567890">
            </div>
             <button type="submit" class="btn-login">
                <i class="fas fa-shield-alt"></i> Buat Pesanan Aman
            </button>
        </div>

        <aside class="order-summary-card">
            <h3>Ringkasan Pesanan</h3>
            <div class="summary-items-list">
                <?php foreach ($items as $item): ?>
                <div class="summary-item">
                    <img src="<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>">
                    <div class="item-details">
                        <span class="item-name"><?= htmlspecialchars($item['nama']) ?></span>
                        <span class="item-qty-price"><?= $item['qty'] ?> x Rp <?= number_format($item['harga']) ?></span>
                    </div>
                    <span class="item-subtotal">Rp <?= number_format($item['subtotal']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="summary-calculation">
                 <div class="summary-line">
                    <span>Subtotal (<?= $jumlahBarang ?> barang)</span>
                    <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>
                <?php if ($diskon > 0): ?>
                <div class="summary-line discount">
                    <span>Diskon (Pembelian > 3 item)</span>
                    <span>- Rp <?= number_format($diskon, 0, ',', '.') ?></span>
                </div>
                <?php endif; ?>
                <div class="summary-total">
                    <span>Grand Total</span>
                    <span>Rp <?= number_format($grandTotal, 0, ',', '.') ?></span>
                </div>
            </div>
        </aside>
    </form>
</main>

<?php include 'inc/footer.php'; ?>
