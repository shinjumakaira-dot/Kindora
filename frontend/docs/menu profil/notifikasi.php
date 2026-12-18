
<?php
session_start();

// DATA NOTIFIKASI AWAL
$data_awal = [
    [
        'judul' => 'Pengajuan Barang Diterima',
        'pesan' => 'Pengajuan barang kamu telah disetujui. Silakan cek halaman Pengajuan Saya untuk informasi selanjutnya.',
        'waktu' => '10 menit yang lalu',
        'ikon' => '📦',
        'kategori' => 'Pengajuan',
        'status' => 'baru'
    ],
    [
        'judul' => 'Donasi Berhasil Ditambahkan',
        'pesan' => 'Barang donasi kamu berhasil ditambahkan ke katalog Kindora.',
        'waktu' => '2 jam yang lalu',
        'ikon' => '🎁',
        'kategori' => 'Donasi',
        'status' => 'baru'
    ],
    [
        'judul' => 'Pesan Baru',
        'pesan' => 'Kamu menerima pesan baru dari penerima donasi. Buka menu Pesan untuk melihat percakapan.',
        'waktu' => 'Kemarin',
        'ikon' => '💬',
        'kategori' => 'Pesan',
        'status' => 'dibaca'
    ],
    [
        'judul' => 'Selamat Datang di Kindora',
        'pesan' => 'Terima kasih telah bergabung bersama Kindora. Mari berbagi dan membantu sesama melalui donasi barang.',
        'waktu' => '2 hari yang lalu',
        'ikon' => '💚',
        'kategori' => 'Informasi',
        'status' => 'dibaca'
    ]
];

// CEK DAN PERBAIKI SESSION NOTIFIKASI
if (!isset($_SESSION['notifikasi']) ||
    !is_array($_SESSION['notifikasi'])) {

    $_SESSION['notifikasi'] = $data_awal;

} else {

    // Hanya mengambil data notifikasi berbentuk array
    $_SESSION['notifikasi'] = array_values(
        array_filter(
            $_SESSION['notifikasi'],
            function ($item) {
                return is_array($item);
            }
        )
    );
}

// PROSES TANDAI SEMUA DIBACA
if (isset($_GET['baca_semua'])) {

    foreach ($_SESSION['notifikasi'] as &$item) {
        $item['status'] = 'dibaca';
    }

    unset($item);

    header("Location: notifikasi.php");
    exit;
}

// AMBIL DATA NOTIFIKASI
$notifikasi = $_SESSION['notifikasi'];

// HITUNG NOTIFIKASI BELUM DIBACA
$jumlah_baru = 0;

foreach ($notifikasi as $item) {
    if (($item['status'] ?? '') === 'baru') {
        $jumlah_baru++;
    }
}

$error = '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifikasi - Kindora</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    background: #f3f8ee;
    color: #123d30;
}

.app-container {
    width: 100%;
    max-width: 480px;
    min-height: 100vh;
    margin: auto;
    background: #f8fbf1;
    padding-bottom: 30px;
    box-shadow: 0 0 25px rgba(0,0,0,.06);
}

/* HEADER */
.header {
    min-height: 120px;
    padding: 25px 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f8f8e8;
}

.back-button {
    text-decoration: none;
    font-size: 28px;
    color: #086443;
}

.brand-logo {
    width: 75px;
    height: 75px;
    object-fit: contain;
}

.header h1 {
    font-size: 25px;
    color: #086443;
    flex: 1;
}

/* CONTENT */
.content {
    padding: 20px 17px 30px;
}

.description {
    color: #668475;
    font-size: 14px;
    line-height: 1.6;
    margin: 8px 0 20px;
}

/* SUMMARY */
.notification-summary {
    background: #e6f3e5;
    border: 1px solid #cce5d1;
    border-radius: 13px;
    padding: 15px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}

.summary-title {
    font-size: 14px;
    font-weight: 600;
    color: #31594b;
}

.summary-count {
    font-size: 13px;
    color: #08734d;
    margin-top: 4px;
}

.btn-read {
    text-decoration: none;
    color: #08734d;
    font-size: 12px;
    font-weight: 700;
}

/* NOTIFICATION CARD */
.notification-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.notification-item {
    display: flex;
    gap: 12px;
    padding: 15px;
    background: white;
    border: 1px solid #cce5d1;
    border-radius: 14px;
    position: relative;
}

.notification-item.unread {
    background: #f1f9ef;
    border-left: 4px solid #08734d;
}

.notification-icon {
    width: 45px;
    height: 45px;
    min-width: 45px;
    border-radius: 50%;
    background: #e3f2e5;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.notification-content {
    flex: 1;
}

.notification-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 5px;
}

.notification-content h3 {
    font-size: 14px;
    color: #31594b;
    margin-bottom: 6px;
}

.notification-content p {
    font-size: 12px;
    color: #668475;
    line-height: 1.6;
}

.notification-time {
    display: block;
    font-size: 11px;
    color: #91a59a;
    margin-top: 9px;
}

.new-label {
    font-size: 10px;
    color: #08734d;
    background: #dff1e1;
    padding: 4px 7px;
    border-radius: 20px;
    font-weight: 700;
}

.empty {
    text-align: center;
    padding: 35px 15px;
    background: white;
    border: 1px solid #cce5d1;
    border-radius: 15px;
    color: #668475;
}

.empty-icon {
    font-size: 40px;
    margin-bottom: 12px;
}

.empty h3 {
    color: #31594b;
    font-size: 16px;
    margin-bottom: 7px;
}

.empty p {
    font-size: 13px;
    line-height: 1.6;
}

@media(max-width:390px) {
    .header h1 {
        font-size: 21px;
    }

    .content {
        padding-left: 13px;
        padding-right: 13px;
    }
}
</style>
</head>

<body>

<div class="app-container">

    <header class="header">

        <a href="profil.php" class="back-button">
            ❮
        </a>

        <img src="../../assets/logonew.png"
             class="brand-logo"
             alt="Logo Kindora">

        <h1>Notifikasi</h1>

    </header>

    <main class="content">

        <h2>Pemberitahuan</h2>

        <p class="description">
            Lihat informasi terbaru mengenai aktivitas
            dan perkembangan akun Kindora kamu.
        </p>

        <section class="notification-summary">

            <div>
                <div class="summary-title">
                    Notifikasi Kamu
                </div>

                <div class="summary-count">
                    <?= $jumlah_baru ?> notifikasi belum dibaca
                </div>
            </div>

            <?php if ($jumlah_baru > 0): ?>
                <a href="notifikasi.php?baca_semua=1"
                   class="btn-read">
                    Tandai Dibaca
                </a>
            <?php endif; ?>

        </section>

        <section class="notification-list">

            <?php if (empty($notifikasi)): ?>

                <div class="empty">
                    <div class="empty-icon">🔔</div>
                    <h3>Belum Ada Notifikasi</h3>
                    <p>
                        Saat ini belum ada pemberitahuan
                        untuk akun kamu.
                    </p>
                </div>

            <?php else: ?>

                <?php foreach ($notifikasi as $item): ?>

                    <div class="notification-item
                        <?= $item['status'] === 'baru' ? 'unread' : '' ?>">

                        <div class="notification-icon">
                            <?= $item['ikon'] ?>
                        </div>

                        <div class="notification-content">

                            <div class="notification-top">

                                <h3>
                                    <?= htmlspecialchars($item['judul']) ?>
                                </h3>

                                <?php if ($item['status'] === 'baru'): ?>
                                    <span class="new-label">
                                        Baru
                                    </span>
                                <?php endif; ?>

                            </div>

                            <p>
                                <?= htmlspecialchars($item['pesan']) ?>
                            </p>

                            <span class="notification-time">
                                <?= htmlspecialchars($item['waktu']) ?>
                            </span>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>
