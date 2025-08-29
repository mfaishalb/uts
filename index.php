<?php 
// session_start(); // Pastikan session_start() ada di header jika diperlukan
include 'inc/header.php'; 

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">


<main>
    <section class="hero-banner-main">
        <div class="container">
            <div class="hero-content">
                <h1>Selamat Datang di FaiShop!</h1>
                <p>Mau makan apa hari ini? Kamu lapar banget ga si pasti</p>
                <a href="produk.php" class="btn btn-primary">Lihat Semua Menu <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <div class="container">
        <section class="features-section">
            <h2 class="section-title">Kenapa Makan di FaiShop?</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <i class="fa-solid fa-truck-fast"></i>
                    <h3>Pembuatan Makanan Cepat</h3>
                    <p>Makakan dijamin sampai ke meja dengan aman dan cepat dan hangat.</p>
                </div>
                <div class="feature-item">
                    <i class="fa-solid fa-tags"></i>
                    <h3>Harga Terbaik</h3>
                    <p>Kami menawarkan harga paling Murah dengan kualitas Makanan terjamin.</p>
                </div>
                <div class="feature-item">
                    <i class="fa-solid fa-shield-halved"></i>
                    <h3>Makanan Sehat dan Aman</h3>
                    <p>Garansi keamanan makanan dengan jaminan BPJS</p>
                </div>
            </div>
        </section>

        <section class="promo-section">
            <h2 class="section-title">Promo Spesial Hari Ini</h2>
            <div class="promo-grid">
                <div class="promo-card promo-large">
                 
                    <div class="promo-content">
                        
                        <h3>Burger Bzz DISKON 50%</h3>
                        <p>Burger Bzz COBAIN DEH SEKARANGG!</p>
                        <a href="produk.php" class="btn btn-secondary">Klaim Promo</a>
                    </div>
                </div>
                <div class="promo-stack">
                   
                    <div class="promo-card promo-small promo-small-1">
                         <img src="img/pizza.png" alt="">
                         <div class="promo-content">
                            <h4>Menu flash Deals</h4>
                            <p>Cashback 30%</p>
                        </div>
                    </div>
                    <div class="promo-card promo-small promo-small-2">
                        <img src="img/steak.png" alt="">
                         <div class="promo-content">
                            <h4>Beli Makan gratis apa?</h4>
                            <p>Beli 1 makanan Gratis 1 Minuman</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="about-section">
            <h2>Tentang FaiShop</h2>
            <p>FaiShop adalah platform e-commerce revolusioner yang dibangun dengan teknologi terkini untuk memberikan pengalaman belanja yang tak terlupakan. Dari barang elektronik hingga kebutuhan fashion, kami menyediakan semua yang Anda butuhkan dalam satu tempat. Kami berkomitmen pada kepuasan pelanggan dan inovasi tanpa henti.</p>
        </section>

    </div>
</main>


<?php include 'inc/footer.php'; ?>