<?php
session_start();
include 'inc/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token tidak valid!");
    }

    if (!isset($_SESSION['user_id'])) {
        die("Anda harus login untuk menghapus pesanan.");
    }

    $id_pesanan = intval($_POST['id_pesanan']);
    $user_id = $_SESSION['user_id'];

    // Cek apakah pesanan milik user
    $check = $conn->prepare("SELECT id_pesanan FROM pesanan WHERE id_pesanan = ? AND id_user = ?");
    $check->bind_param("ii", $id_pesanan, $user_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows === 0) {
        die("Pesanan tidak ditemukan atau bukan milik Anda.");
    }

    // Hapus detail pesanan dulu
    $deleteDetail = $conn->prepare("DELETE FROM pesanan_detail WHERE id_pesanan = ?");
    $deleteDetail->bind_param("i", $id_pesanan);
    $deleteDetail->execute();

    // Hapus pesanan
    $deleteOrder = $conn->prepare("DELETE FROM pesanan WHERE id_pesanan = ?");
    $deleteOrder->bind_param("i", $id_pesanan);
    if ($deleteOrder->execute()) {
        header("Location: history.php?msg=Pesanan berhasil dibatalkan");
    } else {
        die("Gagal menghapus pesanan.");
    }
}
?>
