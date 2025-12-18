<?php
require_once __DIR__ . '/inc/functions.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us - Aurélia Thriftique</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="public/assets/css/styles.css">
    <link rel="stylesheet" href="public/assets/css/header-styles.css">
    <link rel="stylesheet" href="public/assets/css/about-new.css">
</head>
<body>
    <?php include __DIR__.'/public/partials/header.php'; ?>

    <main class="about-page">
        <!-- About Main Content -->
        <section class="about-main">
            <div class="about-container">
                <!-- Left Column - Brand Identity -->
                <div class="about-column about-left">
                    <div class="brand-identity">
                        <h2>BRAND IDENTITY</h2>
                        <div class="identity-content">
                            <p>Logo Aurélia Thriftique merepresentasikan identitas brand fashion preloved yang elegan dan feminin melalui ikon gantungan berbentuk siluet wanita, dipadukan dengan tipografi kaligrafi anggun untuk Aurélia dan serif tipis untuk Thriftique.</p>
                            <p>Nuansa warna pastel (soft pink, cream, ungu) serta bingkai bunga melambangkan keindahan, kelembutan, dan komunitas, sementara tagline "Style Cantik, Harga Hemat" menegaskan nilai utama brand: menghadirkan gaya stylish dengan harga terjangkau dalam semangat fashion berkelanjutan.</p>
                        </div>
                    </div>
                </div>

                <!-- Center Column - Visual -->
                <div class="about-column about-center">
                    <div class="about-visual">
                        <div class="visual-collage">
                            <div class="brand-logo-center">
                                <img src="public/assets/images/logo.png" alt="Aurélia Thriftique Logo" class="logo-circle-img">
                                <div class="tagline">Style Cantik, Harga Hemat</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Brand Description -->
                <div class="about-column about-right">
                    <div class="brand-description">
                        <div class="description-content">
                            <p>Ikon ini Melambangkan fashion (gantungan baju) + kesan anggun & estetik (ornamen bunga). Fokus pada thrift fashion yang cantik & terkurasi.</p>
                            <p>Tipografi serta warna yang digunakan Memberi gambaran seperti butik fashion modern sehingga cocok untuk branding thrift shop dengan nuansa premium.</p>
                            <div class="slogan-quote">"Style Cantik, Harga Hemat"</div>
                            <p>Slogan ini Menyampaikan keunggulan utama toko yaitu menghadirkan fashion thrift yang tetap stylish, trendi, namun tetap terjangkau oleh semua kalangan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__.'/public/partials/footer.php'; ?>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <script src="public/assets/js/app.js"></script>
</body>
</html>
