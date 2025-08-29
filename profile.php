<?php 
// session_start();
include 'inc/header.php'; 
include 'inc/data_user.php'; // Diasumsikan file ini berisi array $users

if (!isset($_SESSION['user'])) { 
    header("Location: login.php"); 
    exit(); 
} 

// Ambil npm dari session "npm_nama" 
list($npm, $nama) = explode("_", $_SESSION['user']); 

// Cek datanya di array user 
if (isset($users[$npm])) { 
    $user = $users[$npm]; 
    $foto = $user['foto']; 
} else { 
    echo "Data user tidak ditemukan!"; 
    exit(); 
} 
?> 
<link rel="stylesheet" href="css/style.css"> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"> 

<div class="login-page-wrapper">
    <div class="profile-card">
        <h2 class="login-title">Profil Pengguna</h2>
        
        <div class="profile-picture-wrapper">
            <img src="<?= htmlspecialchars($foto) ?>" alt="Foto Profil">
        </div>

        <div class="profile-details">
            <p><i class="fa-solid fa-user"></i><strong>Nama:</strong> <?= htmlspecialchars($nama) ?></p>
            <p><i class="fa-solid fa-id-card"></i><strong>NPM:</strong> <?= htmlspecialchars($npm) ?></p>
        </div>
        
        <a href="logout.php" class="btn-logout">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>
</div>

<?php include 'inc/footer.php'; ?>