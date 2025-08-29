
<!DOCTYPE html>
<html>
<head>
    <title>Website Pesan Makan</title>
    <link rel="stylesheet" type="text/css" href="/css/style.css">
</head>
<body>
    <nav class="category-nav">
        <div class="container">
         <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="produk.php">Barang Elektronik</a></li>
                <li><a href="tentang.php">Tentang Kami</a></li>
                
            
            <li> <?php if (isset($_SESSION['user'])): ?>
            <span>👤 <?php echo $_SESSION['user']; ?></span></li>
            <li>   <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?></li>
            </ul>
            </div>
            </nav>
            
    
    
