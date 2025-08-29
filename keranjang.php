<?php
session_start();
include 'inc/koneksi.php';

// Ambil keranjang dari session
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Ambil detail produk dari database berdasarkan ID di cart
$produk = [];
if (!empty($cart)) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $query = "SELECT * FROM produk WHERE id IN ($ids)";
    $result = mysqli_query($conn, $query);
$grand_total=0;
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $produk[$row['id']] = $row;
        }
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<div class="page-header-banner">
    <div class="container">
        <h1>Keranjang Belanja Anda</h1>
    </div>
</div>

<main class="container" style="padding-top: 3rem; padding-bottom: 3rem;">

    <?php if (empty($cart)): ?>
        <div class="cart-empty">
            <i class="fas fa-shopping-cart"></i>
            <h2>Keranjang Anda masih kosong</h2>
            <p>Sepertinya Anda belum menambahkan produk apapun ke keranjang.</p>
            <a href="produk.php" class="btn btn-primary">Mulai Belanja Sekarang</a>
        </div>

    <?php else: ?>
        <div class="cart-layout">

            <div class="cart-items-wrapper">
                <div class="table-responsive">
                    <table class="history-table cart-table">
                        <thead>
                            <tr>
                                <th colspan="2">Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $id => $qty):
                                // Lewati jika produk tidak ditemukan
                                if (!isset($produk[$id])) continue;

                                $item = $produk[$id];
                                $total = $item['harga'] * $qty;
                                $grand_total += $total;
                            ?>
                                <tr>
                                    <td class="product-cell-image">
                                        <img src="<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>">
                                    </td>
                                    <td data-label="Produk" class="product-cell-name">
                                        <?= htmlspecialchars($item['nama']) ?>
                                    </td>
                                    <td data-label="Harga">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                    <td data-label="Jumlah"><?= $qty ?></td>
                                    <td data-label="Total"><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
                                    <td data-label="Aksi">
                                        <a href="update_cart.php?action=remove&id=<?= $id ?>" class="btn-remove-item">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <aside class="cart-summary">
                <h3>Ringkasan Belanja</h3>
                <div class="summary-line">
                    <span>Total Harga</span>
                    <span>Rp <?= number_format($grand_total, 0, ',', '.') ?></span>
                </div>
                <div class="summary-total">
                    <span>Grand Total</span>
                    <span>Rp <?= number_format($grand_total, 0, ',', '.') ?></span>
                </div>
                <a href="checkout.php" class="btn btn-primary btn-checkout">
                    Lanjut ke Checkout <i class="fas fa-arrow-right"></i>
                </a>
            </aside>

        </div>
    <?php endif; ?>
</main>

<?php include 'inc/footer.php'; // <-- Memuat footer ?>