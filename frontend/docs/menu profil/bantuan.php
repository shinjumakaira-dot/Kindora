
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bantuan - Kindora</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f8ee;
            color: #123d30;
        }

        .app-container {
            max-width: 480px;
            min-height: 100vh;
            margin: auto;
            background: #f8fbf1;
            box-shadow: 0 0 25px rgba(0,0,0,.06);
        }

        .header {
            background: #f8f8e8;
            padding: 22px 18px;
            display: flex;
            align-items: center;
            gap: 13px;
            border-bottom: 1px solid #e4eddf;
        }

        .back-button {
            text-decoration: none;
            font-size: 28px;
            color: #086443;
        }

        .brand-logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
        }

        .header h1 {
            font-size: 22px;
            color: #086443;
        }

        .content {
            padding: 22px 17px 35px;
        }

        .intro {
            margin-bottom: 20px;
        }

        .intro h2 {
            font-size: 21px;
            margin-bottom: 9px;
            color: #086443;
        }

        .intro p {
            color: #668475;
            font-size: 14px;
            line-height: 1.7;
        }

        .help-card {
            background: white;
            border: 1px solid #cce5d1;
            border-radius: 15px;
            padding: 17px;
            margin-bottom: 13px;
            display: flex;
            gap: 13px;
            align-items: flex-start;
        }

        .help-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            background: #e7f4e8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .help-card h3 {
            font-size: 15px;
            color: #086443;
            margin-bottom: 6px;
        }

        .help-card p {
            font-size: 13px;
            color: #668475;
            line-height: 1.6;
        }

        .faq-link {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #08734d;
            color: white;
            padding: 14px;
            border-radius: 11px;
            font-weight: bold;
            margin-top: 20px;
        }

        .contact-card {
            background: #eaf5e9;
            border-radius: 15px;
            padding: 18px;
            margin-top: 20px;
            text-align: center;
        }

        .contact-card h3 {
            color: #086443;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .contact-card p {
            color: #668475;
            font-size: 13px;
            line-height: 1.6;
        }
    </style>
</head>
<body>

<div class="app-container">

    <div class="header">
        <a href="profil.php" class="back-button">‹</a>
        <img src="../../assets/logonew.png" class="brand-logo" alt="Kindora">
        <h1>Bantuan</h1>
    </div>

    <div class="content">

        <div class="intro">
            <h2>Pusat Bantuan</h2>
            <p>
                Selamat datang di pusat bantuan Kindora.
                Temukan informasi dan panduan untuk membantu
                kamu menggunakan aplikasi Kindora.
            </p>
        </div>

        <div class="help-card">
            <div class="help-icon">🎁</div>
            <div>
                <h3>Donasi Barang</h3>
                <p>
                    Pelajari cara menambahkan barang donasi,
                    melengkapi informasi, dan mengunggah foto barang.
                </p>
            </div>
        </div>

        <div class="help-card">
            <div class="help-icon">📦</div>
            <div>
                <h3>Pengajuan Barang</h3>
                <p>
                    Temukan panduan memilih barang di katalog,
                    mengajukan permintaan, dan memantau status pengajuan.
                </p>
            </div>
        </div>

        <div class="help-card">
            <div class="help-icon">👤</div>
            <div>
                <h3>Pengelolaan Akun</h3>
                <p>
                    Kamu dapat memperbarui informasi pribadi
                    dan mengganti kata sandi melalui menu Profil.
                </p>
            </div>
        </div>

        <div class="help-card">
            <div class="help-icon">💬</div>
            <div>
                <h3>Pesan</h3>
                <p>
                    Gunakan fitur pesan untuk berkomunikasi
                    dengan pengguna lain terkait kegiatan donasi.
                </p>
            </div>
        </div>

        <a href="faq.php" class="faq-link">
            Lihat Pertanyaan Umum (FAQ)
        </a>

        <div class="contact-card">
            <h3>Masih Membutuhkan Bantuan?</h3>
            <p>
                Jika mengalami kendala, silakan hubungi
                tim pengelola Kindora melalui kontak resmi
                yang disediakan.
            </p>
        </div>

    </div>
</div>

</body>
</html>
