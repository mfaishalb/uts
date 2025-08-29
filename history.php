<?php
session_start();
include 'inc/koneksi.php';
include 'inc/header.php'; // Memuat header situs

// Misplaced CSRF token logic from original code, moved to a more logical place if needed,
// but for now, it's just removed from the error block.
// if (empty($_SESSION['csrf_token'])) {
//     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
// }

?>

<div class="page-header-banner">
    <div class="container">
        <h1>Riwayat Pesanan Saya</h1>
    </div>
</div>

<main class="container" style="padding-top: 3rem; padding-bottom: 3rem;">
    <?php
    // Cek apakah pengguna sudah login
    if (!isset($_SESSION['user_id'])) {
        // Tampilkan pesan error yang sudah di-style
        echo '
            <div class="alert alert-danger" style="max-width: 600px; margin: 2rem auto; text-align: center;">
                <i class="fas fa-exclamation-triangle"></i>
                <span>Anda harus <a href="login.php" style="font-weight: bold; text-decoration: underline;">login</a> terlebih dahulu untuk melihat riwayat pesanan.</span>
            </div>
        ';
    } else {
        $user_id = $_SESSION['user_id'];

        $sql = "
            SELECT p.id_pesanan, p.tanggal_pesan, p.alamat, p.no_hp, p.total_harga,
                   GROUP_CONCAT(CONCAT(pr.nama, ' (', pd.qty, 'x)') SEPARATOR '<br>') AS produk
            FROM pesanan p
            JOIN pesanan_detail pd ON p.id_pesanan = pd.id_pesanan
            JOIN produk pr ON pd.id_produk = pr.id
            WHERE p.id_user = ?
            GROUP BY p.id_pesanan
            ORDER BY p.tanggal_pesan DESC
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if (!$result) {
            die("Query error: " . $conn->error);
        }

        // Cek apakah ada data pesanan
        if ($result->num_rows > 0) {
    ?>
            <div class="table-responsive">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Tanggal</th>
                            <th>Detail Produk</th>
                            <th>Alamat Pengiriman</th>
                            <th>No. HP</th>
                            <th>Total Tagihan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td data-label="ID Pesanan"><strong>#<?= htmlspecialchars($row['id_pesanan']) ?></strong></td>
                                <td data-label="Tanggal"><?= date('d M Y, H:i', strtotime($row['tanggal_pesan'])) ?></td>
                                <td data-label="Produk"><?= $row['produk'] // GROUP_CONCAT already provides the list ?></td>
                                <td data-label="Alamat"><?= htmlspecialchars($row['alamat']) ?></td>
                                <td data-label="No. HP"><?= htmlspecialchars($row['no_hp']) ?></td>
                                <td data-label="Total"><strong>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></strong></td>
                                  <td data-label="Aksi">
                <form action="delete_order.php" method="POST" onsubmit="return confirm('Yakin mau batalkan pesanan ini?');">
                    <input type="hidden" name="id_pesanan" value="<?= htmlspecialchars($row['id_pesanan']) ?>">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
    <?php
        } else {
            // Tampilkan pesan jika tidak ada riwayat pesanan
            echo '
                <div class="alert alert-total" style="background-color: #e6f0ff; color: var(--dark-text); border-color: #b8d4ff; max-width: 600px; margin: 2rem auto; text-align: center;">
                    <i class="fas fa-info-circle" style="color: var(--primary-blue);"></i>
                    <span>Anda belum memiliki riwayat pesanan. Yuk, mulai belanja!</span>
                </div>
            ';
        }
        $stmt->close();
    }
    ?>
</main>

<?php include 'inc/footer.php'; // Memuat footer situs ?>