
<?php
$riwayatDonasi = [
    [
        "nama" => "Tas Ransel Anak",
        "tanggal" => "18 November 2026",
        "status" => "Selesai",
        "gambar" => "../../assets/tas-ransel.jpg"
    ],
    [
        "nama" => "Seragam Sekolah",
        "tanggal" => "15 November 2026",
        "status" => "Selesai",
        "gambar" => "../../assets/seragam.png"
    ],
    [
        "nama" => "Sepatu Sekolah",
        "tanggal" => "12 November 2026",
        "status" => "Dalam Proses",
        "gambar" => "../../assets/sepatu.jpg"
    ],
    [
        "nama" => "Jaket Anak",
        "tanggal" => "5 November 2026",
        "status" => "Menunggu Konfirmasi",
        "gambar" => "../../assets/jaket.webp"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Donasi Saya - Kindora</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f7ec;
            color: #123d32;
        }

        /* CONTAINER UTAMA */
        .app-container {
            width: 100%;
            max-width: 515px;
            min-height: 100vh;
            margin: 0 auto;
            background: #fbfced;
            padding-bottom: 110px;
            border-radius: 28px;
            overflow: hidden;
        }

        /* HEADER */
        .header {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 50px 20px 25px;
            background: #fbfced;
        }

        .back-button {
            text-decoration: none;
            color: #086344;
            font-size: 30px;
            font-weight: bold;
            line-height: 1;
        }

        .header h1 {
            font-size: 23px;
            color: #086344;
            font-weight: bold;
        }

        /* KONTEN */
        .content {
            padding: 15px 18px 25px;
        }

        .intro {
            margin-bottom: 20px;
        }

        .intro h2 {
            color: #086344;
            font-size: 21px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        .intro p {
            color: #64766d;
            font-size: 13px;
        }

        /* DAFTAR RIWAYAT */
        .riwayat-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .riwayat-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            border: 1px solid #d7e5cd;
            border-radius: 17px;
            background: #fffef5;
        }

        .riwayat-card img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            flex-shrink: 0;
        }

        .riwayat-info {
            flex: 1;
            min-width: 0;
        }

        .riwayat-info h3 {
            font-size: 15px;
            color: #173e32;
            margin-bottom: 7px;
        }

        .riwayat-info p {
            font-size: 12px;
            color: #849087;
            margin-bottom: 9px;
        }

        /* STATUS DONASI */
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .selesai {
            color: #087348;
            background: #e4f3e9;
        }

        .proses {
            color: #b7791f;
            background: #fff1d1;
        }

        .menunggu {
            color: #3465a4;
            background: #e8f0fc;
        }

        /* FOOTER NAVIGASI */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 515px;
            height: 92px;
            background: linear-gradient(110deg, #08734d, #006044);
            display: flex;
            justify-content: space-around;
            align-items: center;
            border-radius: 0 0 28px 28px;
            z-index: 100;
            padding-bottom: 8px;
        }

        .nav-item {
            text-decoration: none;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
            font-size: 13px;
        }

        .nav-icon {
            font-size: 25px;
            line-height: 1;
        }

        .nav-item.active {
            color: #ffffff;
            font-weight: bold;
            text-decoration: underline;
            text-decoration-thickness: 2px;
            text-underline-offset: 8px;
        }

        /* TAMPILAN MOBILE */
        @media (max-width: 515px) {
            .app-container {
                border-radius: 0;
            }

            .bottom-nav {
                border-radius: 0;
            }
        }

        /* TAMPILAN DESKTOP */
        @media (min-width: 600px) {
            .app-container {
                margin-top: 20px;
                min-height: calc(100vh - 20px);
            }
        }
    </style>
</head>

<body>

<div class="app-container">

    <!-- HEADER -->
    <header class="header">
        <a href="donasi.php" class="back-button">‹</a>
        <h1>Riwayat Donasi</h1>
    </header>

    <!-- KONTEN RIWAYAT -->
    <main class="content">

        <div class="intro">
            <p>Daftar barang yang pernah kamu donasikan.</p>
        </div>

        <div class="riwayat-list">

            <?php foreach ($riwayatDonasi as $item): ?>

                <div class="riwayat-card">

                    <img
                        src="<?= htmlspecialchars($item['gambar']) ?>"
                        alt="<?= htmlspecialchars($item['nama']) ?>"
                    >

                    <div class="riwayat-info">

                        <h3>
                            <?= htmlspecialchars($item['nama']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($item['tanggal']) ?>
                        </p>

                        <?php
                        if ($item['status'] == 'Selesai') {
                            $classStatus = 'selesai';
                            $ikon = '✓';
                        } elseif ($item['status'] == 'Dalam Proses') {
                            $classStatus = 'proses';
                            $ikon = '◷';
                        } else {
                            $classStatus = 'menunggu';
                            $ikon = '◷';
                        }
                        ?>

                        <span class="status <?= $classStatus ?>">
                            <?= $ikon . ' ' . htmlspecialchars($item['status']) ?>
                        </span>

                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    </main>

</div>

<!-- FOOTER NAVIGASI -->
<nav class="bottom-nav">

    <a href="../menu beranda/beranda.php" class="nav-item">
        <span class="nav-icon">⌂</span>
        <span>Beranda</span>
    </a>

    <a href="../menu katalog/katalog.php" class="nav-item">
        <span class="nav-icon">⌕</span>
        <span>Katalog</span>
    </a>

    <a href="donasi.php" class="nav-item active">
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

</body>
</html>
