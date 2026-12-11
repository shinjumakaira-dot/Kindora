
<?php
// Data contoh donasi sementara sebelum integrasi backend
$donasi = [
    [
        "nama" => "Seragam Sekolah",
        "kategori" => "Pakaian",
        "kondisi" => "Baik",
        "donatur" => "Siti Aisyah",
        "lokasi" => "Semen, Kota Kediri",
        "waktu" => "2 jam yang lalu",
        "status" => "Menunggu Konfirmasi",
        "gambar" => "../../assets/seragam2.jpg"
    ],
    [
        "nama" => "Buku Pelajaran",
        "kategori" => "Buku",
        "kondisi" => "Baik",
        "donatur" => "Budi Santoso",
        "lokasi" => "Mojoroto Kota Kediri",
        "waktu" => "5 jam yang lalu",
        "status" => "Dalam proses",
        "gambar" => "../../assets/buku2.png"
    ],
    [
        "nama" => "Tas Ransel Anak",
        "kategori" => "Tas",
        "kondisi" => "Baik",
        "donatur" => "Rina Lestari",
        "lokasi" => "Ngampel Kota Kediri",
        "waktu" => "8 jam yang lalu",
        "status" => "Tersedia",
        "gambar" => "../../assets/tas-ransel2.avif"
    ],
    [
        "nama" => "Sepatu Sekolah",
        "kategori" => "Sepatu",
        "kondisi" => "Cukup Baik",
        "donatur" => "Andi Pratama",
        "lokasi" => "Pagu Kab.Kediri",
        "waktu" => "1 hari yang lalu",
        "status" => "Sudah didonasikan",
        "gambar" => "../../assets/sepatu2.jpg"
    ]
];

$kategori = [
    ["nama" => "Pakaian", "icon" => "👕"],
    ["nama" => "Buku", "icon" => "📙"],
    ["nama" => "Tas", "icon" => "🎒"],
    ["nama" => "Sepatu", "icon" => "👟"],
    ["nama" => "Peralatan Rumah", "icon" => "🏠"],
    ["nama" => "Alat Sekolah", "icon" => "🎓"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Kindora</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        html {
            min-height: 100%;
        }

        body {
            min-height: 100vh;
            background: #f3f8ee;
            color: #087b55;
            margin: 0;
            padding: 0;
        }

        /* CONTAINER UTAMA */

        .app-container {
            width: 100%;
            max-width: 500px;
            min-height: 100vh;
            margin: 0 auto;
            background: #FBFBED;
            padding-bottom: 115px;
            position: relative;
            box-shadow: 0 0 25px rgba(0, 80, 50, 0.08);
        }

        /* SAPAAN PENGGUNA */
        .greeting {
            padding: 0 20px;
            margin: 0 0 20px;
        }

        .greeting h2 {
            font-size: 20px;
            color: #086443;
            margin-bottom: 5px;
        }

        .greeting p {
            font-size: 13px;
            color: #63a98b;
        }

        /* HEADER */

        .header {
            padding: 25px 20px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0px
        }

        .brand-logo {
            width: 110px;
            height: 110px;
            object-fit: contain;
            margin-top: -15px;
            margin-bottom: -15px;
            margin-left: -12px;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 40px;
            font-weight: bold;
            color: #2E7D32;
            margin-left: -12px
        }

        .notification {
            border: none;
            background: transparent;
            font-size: 27px;
            color: #087b55;
            cursor: pointer;
            position: relative;
        }

        .notification::after {
            content: "";
            position: absolute;
            width: 10px;
            height: 10px;
            background: #f26942;
            border-radius: 50%;
            right: 0;
            top: 2px;
        }

        /* SEARCH */

        .search-area {
            display: flex;
            gap: 10px;
            padding: 0 20px;
            margin-bottom: 25px;
        }

        .search-box {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            border: 1.5px solid #d6ebd9;
            border-radius: 30px;
            background: white;
        }

        .search-box span {
            font-size: 23px;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            font-size: 14px;
            color: #087b55;
            background: transparent;
        }

        .search-box input::placeholder {
            color: #78b49b;
        }

        .filter-button {
            border: 1.5px solid #d6ebd9;
            border-radius: 30px;
            padding: 0 15px;
            background: white;
            color: #087b55;
            font-size: 14px;
            cursor: pointer;
        }

        /* BANNER */

        .hero {
            margin: 0 20px 15px;
            min-height: 225px;
            border-radius: 25px;
            padding: 18px;
            background: linear-gradient(115deg, #dff4df, #c9edcb);
            display: flex;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            background: rgba(255,255,255,0.25);
            border-radius: 50%;
            right: -45px;
            top: 30px;
        }

        .hero-content {
            width: 58%;
            z-index: 1;
        }

        .hero-content h2 {
            color: #086443;
            font-size: 25px;
            line-height: 1.12;
            margin-bottom: 12px;
            font-weight: 800;
        }

        .hero-content p {
            color: #075c43;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .hero-button {
            display: inline-block;
            padding: 10px 16px;
            background: #087b55;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
        }

        .hero-illustration {
            width: 42%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1;
        }

        .donation-box {
            font-size: 90px;
            transform: rotate(-5deg);
            filter: drop-shadow(0 7px 5px rgba(0,0,0,0.08));
        }

        .hero-heart {
            position: absolute;
            right: 25px;
            top: 25px;
            font-size: 25px;
        }

        .slider-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 0 0 25px;
        }

        .slider-dots span {
            width: 13px;
            height: 9px;
            border-radius: 10px;
            background: #d9eddd;
        }

        .slider-dots span.active {
            width: 20px;
            background: #087b55;
        }

        /* SECTION */

        .section {
            margin: 0 20px 25px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .section-heading h2 {
            font-size: 22px;
            color: #086b4c;
        }

        .see-all {
            color: #087b55;
            font-size: 13px;
            text-decoration: none;
        }

        /* CATEGORY */

        .category-list {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 8px;
        }

        .category-item {
            text-align: center;
            cursor: pointer;
            color: #075c43;
            text-decoration: none;
            min-width: 0;
        }

        .category-icon {
            width: 100%;
            aspect-ratio: 1;
            max-width: 70px;
            margin: auto auto 8px;
            border-radius: 20px;
            background: #e0f4df;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 31px;
        }

        .category-item:nth-child(2) .category-icon {
            background: #fff0ce;
        }

        .category-item span:last-child {
            display: block;
            font-size: 11px;
            line-height: 1.3;
        }

        /* DONATION CARDS */

        .donation-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .donation-card {
            border: 1.5px solid #d8edda;
            border-radius: 19px;
            padding: 11px;
            display: flex;
            gap: 9px;
            background: #fbfdf8;
            min-width: 0;
            box-shadow: 0 3px 8px rgba(0, 80, 50, 0.04);
        }
                
        .product-image {
            width: 40%;
            min-width: 0;
            min-height: 105px;
            border-radius: 15px;
            background: #eeeae2;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            min-height: 105px;
            object-fit: cover;
            display: block;
        }

        .image-fallback {
            width: 100%;
            min-height: 105px;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }



        .product-info {
            flex: 1;
            min-width: 0;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            color: white;
            margin-bottom: 7px;
            white-space: nowrap;
        }

        .available {
            background: #087b55;
        }

        .process {
            background: #ffdc83;
            color: #075c43;
        }

        .donated {
            background: #ffb6b2;
            color: #075c43;
        }

        .product-info h3 {
            font-size: 13px;
            color: #075c43;
            margin-bottom: 7px;
            overflow-wrap: anywhere;
        }

        .product-detail {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #63a98b;
            font-size: 10px;
            margin-top: 7px;
            line-height: 1.3;
        }

        .product-detail strong {
            color: #087b55;
            font-weight: 500;
        }

        /* QUOTE */

        .quote {
            margin: 0 20px 20px;
            padding: 13px 15px;
            border-radius: 23px;
            background: #dff3df;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .quote-icon {
            font-size: 30px;
        }

        .quote p {
            flex: 1;
            font-size: 12px;
            line-height: 1.5;
            color: #087b77;
        }

        .quote-heart {
            font-size: 23px;
        }

        /* BOTTOM NAVIGATION */

        /*
           Navigasi diletakkan langsung di dalam BODY,
           bukan di dalam .app-container.
           Dengan begitu navigasi tetap menempel pada viewport.
        */

        .bottom-nav {
            position: fixed !important;
            bottom: 0 !important;
            left: 50% !important;
            transform: translateX(-50%);
            width: 100%;
            max-width: 500px;
            height: 90px;
            background: linear-gradient(110deg, #086344, #087b55);
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            align-items: center;
            padding: 8px 5px 12px;
            border-radius: 0 0 25px 25px;
            z-index: 99999;
        }

        .nav-item {
            text-decoration: none;
            color: #e4f4e8;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            position: relative;
        }

        .nav-item .nav-icon {
            font-size: 25px;
        }

        .nav-item.active {
            color: white;
            font-weight: 700;
        }

        .nav-item.active::after {
            content: "";
            position: absolute;
            width: 65%;
            height: 3px;
            background: white;
            border-radius: 5px;
            bottom: -9px;
        }

        /* GAMBAR KARTU DONASI */
    
        .image-fallback {
            width: 100%;
            height: 100%;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        /* RESPONSIVE */

        @media (min-width: 600px) {
            body {
                padding-top: 20px;
            }

            .app-container {
                border-radius: 25px 25px 0 0;
                overflow: visible;
            }

            .bottom-nav {
                bottom: 0 !important;
                border-radius: 0 0 25px 25px;
            }
        }

        @media (max-width: 360px) {
            .hero-content h2 {
                font-size: 21px;
            }

            .hero-content p {
                font-size: 12px;
            }

            .donation-card {
                padding: 8px;
                gap: 6px;
            }

            .product-info h3 {
                font-size: 11px;
            }

            .product-detail {
                font-size: 9px;
            }

            .category-list {
                gap: 4px;
            }

            .category-item span:last-child {
                font-size: 9px;
            }
        }
    </style>
</head>

<body>

<!-- KONTEN BERANDA -->
<div class="app-container">

    <!-- HEADER -->
    <header class="header">
        <div class="brand">
            <img src="../../assets/logonew.png" alt="Logo Kindora" class="brand-logo">
            <span class="brand-name">Kindora</span>
        </div>

        <button class="notification" onclick="showNotification()">
            🔔
        </button>
    </header>

    <!-- SAPAAN PENGGUNA -->
    <div class="greeting">
        <h2>Halo, <?= htmlspecialchars($_SESSION['akun']['nama'] ?? 'Pengguna') ?>! 👋</h2>
        <p>Selamat datang kembali di Kindora.</p>
    </div>

    <!-- SEARCH -->
    <div class="search-area">
        <div class="search-box">
            <span>⌕</span>
            <input
                type="text"
                id="searchInput"
                placeholder="Cari barang donasi..."
                oninput="searchDonation()"
            >
        </div>

        <button class="filter-button" onclick="showFilter()">
            ☷ &nbsp; Filter
        </button>
    </div>

    <!-- BANNER -->
    <section class="hero">
        <div class="hero-content">
            <h2>Berbagi Barang, Menebar Kebahagiaan</h2>

            <p>
                Barang layak pakai Anda bisa menjadi harapan
                bagi mereka yang membutuhkan.
            </p>

            <a href="../menu donasi/donasi.php" class="hero-button">
                Donasi Sekarang →
            </a>
        </div>

        <div class="hero-illustration">
            <div class="donation-box">📦</div>
        </div>

        <span class="hero-heart">💚</span>
    </section>

    <div class="slider-dots">
        <span class="active"></span>
        <span></span>
        <span></span>
    </div>

    <!-- KATEGORI -->
    <section class="section">
        <div class="section-heading">
            <h2>Kategori Populer</h2>
            <a href="../menu katalog/katalog.php" class="see-all">
                Lihat Semua ›
            </a>
        </div>

        <div class="category-list">
            <?php foreach ($kategori as $item): ?>
                <a
                    href="../menu katalog/katalog.php?kategori=<?= urlencode($item['nama']) ?>"
                    class="category-item"
                >
                    <div class="category-icon">
                        <?= $item['icon'] ?>
                    </div>

                    <span><?= htmlspecialchars($item['nama']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- DONASI TERBARU -->
    <section class="section">
        <div class="section-heading">
            <h2>Donasi Terbaru</h2>
            <a href="../menu katalog/katalog.php" class="see-all">
                Lihat Semua ›
            </a>
        </div>

        <div class="donation-grid" id="donationGrid">

        
        <?php foreach ($donasi as $item): ?>

            <?php
                $statusClass = "available";

                if ($item['status'] === "Dalam proses") {
                    $statusClass = "process";
                } elseif ($item['status'] === "Sudah didonasikan") {
                    $statusClass = "donated";
                }
            ?>

            <article
                class="donation-card"
                data-name="<?= strtolower(htmlspecialchars($item['nama'])) ?>"
                data-category="<?= strtolower(htmlspecialchars($item['kategori'])) ?>"
            >

                <!-- GAMBAR BARANG -->
                <div class="product-image">
                    <img
                        src="<?= htmlspecialchars($item['gambar']) ?>"
                        alt="<?= htmlspecialchars($item['nama']) ?>"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >

                    <div class="image-fallback" style="display:none;">
                        📦
                    </div>
                </div>

                <!-- INFORMASI BARANG -->
                <div class="product-info">

                    <!-- STATUS -->
                    <span class="status <?= $statusClass ?>">
                        <?= htmlspecialchars($item['status']) ?>
                    </span>

                    <!-- NAMA BARANG -->
                    <h3>
                        <?= htmlspecialchars($item['nama']) ?>
                    </h3>

                    <!-- KATEGORI -->
                    <div class="product-detail">
                        <span>🏷️</span>
                        <strong>
                            <?= htmlspecialchars($item['kategori']) ?>
                        </strong>
                    </div>

                    <!-- KONDISI -->
                    <div class="product-detail">
                        <span>📋</span>
                        Kondisi:
                        <?= htmlspecialchars($item['kondisi']) ?>
                    </div>

                    <!-- DONATUR -->
                    <div class="product-detail">
                        <span>👤</span>
                        Donatur:
                        <?= htmlspecialchars($item['donatur']) ?>
                    </div>

                    <!-- LOKASI -->
                    <div class="product-detail">
                        <span>📍</span>
                        <?= htmlspecialchars($item['lokasi']) ?>
                    </div>

                    <!-- WAKTU -->
                    <div class="product-detail">
                        <span>🕒</span>
                        <?= htmlspecialchars($item['waktu']) ?>
                    </div>

                    

                </div>

            </article>

        <?php endforeach; ?>


        </div>

        <p id="emptyMessage" style="display:none; text-align:center; padding:20px;">
            Barang yang kamu cari tidak ditemukan.
        </p>
    </section>

    <!-- QUOTE -->
    <div class="quote">
        <span class="quote-icon">🌿</span>

        <p>
            Mari berbagi, karena sekecil apa pun bantuan,
            akan sangat berarti bagi mereka yang membutuhkan.
        </p>

        <span class="quote-heart">♡</span>
    </div>

</div>

<!-- BOTTOM NAVIGATION: DI LUAR APP-CONTAINER -->
<nav class="bottom-nav">

    <a href="beranda.php" class="nav-item active">
        <span class="nav-icon">⌂</span>
        <span>Beranda</span>
    </a>

    <a href="../menu katalog/katalog.php" class="nav-item">
        <span class="nav-icon">⌕</span>
        <span>Katalog</span>
    </a>

    <a href="../menu donasi/donasi.php" class="nav-item">
        <span class="nav-icon">♡</span>
        <span>Donasi</span>
    </a>

    <a href="../menu pesan/pesan.php" class="nav-item">
        <span class="nav-icon">✉</span>
        <span>Pesan</span>
    </a>

    <a href="../menu profil/profil.php" class="nav-item">
        <span class="nav-icon">♙</span>
        <span>Profil</span>
    </a>

</nav>

<script>
    // PENCARIAN BARANG DONASI
    function searchDonation() {
        const keyword = document
            .getElementById("searchInput")
            .value.toLowerCase();

        const cards = document.querySelectorAll(".donation-card");
        let found = 0;

        cards.forEach(card => {
            const name = card.dataset.name;
            const category = card.dataset.category;

            const match =
                name.includes(keyword) ||
                category.includes(keyword);

            card.style.display = match ? "flex" : "none";

            if (match) found++;
        });

        document.getElementById("emptyMessage").style.display =
            found === 0 ? "block" : "none";
    }

    // NOTIFIKASI SEMENTARA
    function showNotification() {
        alert("Belum ada notifikasi baru.");
    }

    // FILTER SEMENTARA BERDASARKAN KATEGORI
    function showFilter() {
        const pilihan = prompt(
            "Masukkan kategori:\n" +
            "Pakaian, Buku, Tas, Sepatu, Peralatan Rumah, Alat Sekolah"
        );

        if (pilihan === null) return;

        const keyword = pilihan.toLowerCase().trim();
        const cards = document.querySelectorAll(".donation-card");
        let found = 0;

        cards.forEach(card => {
            const category = card.dataset.category;

            const match =
                keyword === "" || category.includes(keyword);

            card.style.display = match ? "flex" : "none";

            if (match) found++;
        });

        document.getElementById("emptyMessage").style.display =
            found === 0 ? "block" : "none";

        document.getElementById("searchInput").value = "";
    }
</script>

</body>
</html>
