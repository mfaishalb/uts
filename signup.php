<?php
include 'inc/header.php';
include 'inc/koneksi.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    // --- LOGIKA PHP ANDA TETAP SAMA, TIDAK DIUBAH ---
    $username = trim($_POST['username']);
    $nama = trim($_POST['nama']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);

    if ($password !== $confirm) {
        $error = "Password dan konfirmasi password tidak sama!";
    } else {
        // Cek apakah username sudah ada
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        if (!$stmt) {
            die("Query error: " . $conn->error);
        }
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username sudah digunakan!";
        } else {
            // Default value
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $foto = "img/user1.png";
            $role = "customer";

            // Insert user baru
            $stmt = $conn->prepare("INSERT INTO users (username, nama, password, foto, role) VALUES (?, ?, ?, ?, ?)");
            if (!$stmt) {
                die("Query error: " . $conn->error);
            }
            $stmt->bind_param("sssss", $username, $nama, $hash, $foto, $role);

            if ($stmt->execute()) {
                $success = "Akun berhasil dibuat! Silakan <a href='login.php' style='font-weight: bold; text-decoration: underline;'>login</a>.";
            } else {
                $error = "Terjadi kesalahan: " . $stmt->error;
            }
        }
        $stmt->close();
    }
}
?>

<main class="login-page-wrapper">
    <div class="login-card">
        <h2>Daftar Akun Baru</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-total">
                <i class="fas fa-check-circle"></i>
                <span><?= $success /* Jangan gunakan htmlspecialchars di sini agar link bisa diklik */ ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <button type="submit" name="signup" class="btn-login">Daftar</button>
        </form>

        <p style="text-align: center; margin-top: 1.5rem; color: #555;">
            Sudah punya akun? <a href="login.php" style="color: var(--primary-blue); font-weight: 600;">Login di sini</a>
        </p>
    </div>
</main>


<?php include 'inc/footer.php'; ?>