
<?php
session_start();

$faq = [
    [
        "pertanyaan" => "Apa itu Kindora?",
        "jawaban" => "Kindora merupakan platform digital yang membantu mempertemukan donatur dengan penerima melalui kegiatan berbagi barang yang masih layak digunakan."
    ],
    [
        "pertanyaan" => "Bagaimana cara melakukan donasi barang?",
        "jawaban" => "Buka menu Donasi, pilih Tambah Barang Donasi, kemudian lengkapi informasi barang dan unggah foto barang yang ingin disumbangkan."
    ],
    [
        "pertanyaan" => "Bagaimana cara mengajukan barang?",
        "jawaban" => "Buka menu Katalog, pilih barang yang dibutuhkan, lihat detail barang, kemudian tekan tombol Ajukan Barang dan lengkapi formulir pengajuan."
    ],
    [
        "pertanyaan" => "Bagaimana cara mengetahui status pengajuan?",
        "jawaban" => "Kamu dapat memantau perkembangan pengajuan melalui menu Pengajuan Saya pada halaman Profil."
    ],
    [
        "pertanyaan" => "Apakah informasi akun dapat diubah?",
        "jawaban" => "Ya. Kamu dapat mengubah nama, username, email, nomor telepon, tanggal lahir, dan alamat melalui menu Ubah Informasi Akun."
    ],
    [
        "pertanyaan" => "Bagaimana cara mengganti kata sandi?",
        "jawaban" => "Buka menu Profil, pilih Ubah Kata Sandi, kemudian masukkan kata sandi lama dan kata sandi baru sesuai petunjuk."
    ],
    [
        "pertanyaan" => "Bagaimana cara menghubungi pengguna lain?",
        "jawaban" => "Gunakan fitur Pesan untuk berkomunikasi dengan pengguna lain terkait proses donasi atau pengajuan barang."
    ],
    [
        "pertanyaan" => "Apa yang harus dilakukan jika mengalami kendala?",
        "jawaban" => "Buka menu Bantuan untuk membaca panduan penggunaan atau hubungi tim pengelola Kindora melalui kontak resmi yang tersedia."
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Kindora</title>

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
            color: #086443;
            margin-bottom: 8px;
        }

        .intro p {
            color: #668475;
            font-size: 14px;
            line-height: 1.7;
        }

        .faq-item {
            background: white;
            border: 1px solid #cce5d1;
            border-radius: 13px;
            margin-bottom: 12px;
            overflow: hidden;
        }

        .faq-question {
            width: 100%;
            padding: 16px;
            border: none;
            background: white;
            color: #086443;
            font-size: 14px;
            font-weight: 600;
            text-align: left;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            cursor: pointer;
        }

        .faq-question span:last-child {
            font-size: 20px;
            flex-shrink: 0;
        }

        .faq-answer {
            display: none;
            padding: 0 16px 16px;
            color: #668475;
            font-size: 13px;
            line-height: 1.7;
        }

        .faq-item.active .faq-answer {
            display: block;
        }

        .faq-item.active .faq-question {
            border-bottom: 1px solid #edf3e9;
        }

        .bottom-info {
            margin-top: 22px;
            padding: 17px;
            background: #eaf5e9;
            border-radius: 13px;
            text-align: center;
        }

        .bottom-info h3 {
            color: #086443;
            font-size: 15px;
            margin-bottom: 7px;
        }

        .bottom-info p {
            color: #668475;
            font-size: 13px;
            line-height: 1.6;
        }

        .bottom-info a {
            display: inline-block;
            margin-top: 12px;
            color: #08734d;
            font-weight: bold;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="app-container">

    <div class="header">
        <a href="bantuan.php" class="back-button">‹</a>
        <img src="../../assets/logonew.png" class="brand-logo" alt="Kindora">
        <h1>FAQ</h1>
    </div>

    <div class="content">

        <div class="intro">
            <h2>Pertanyaan Umum</h2>
            <p>
                Temukan jawaban dari berbagai pertanyaan
                yang sering diajukan oleh pengguna Kindora.
                Tekan pertanyaan untuk melihat jawabannya.
            </p>
        </div>

        <?php foreach ($faq as $index => $item): ?>
            <div class="faq-item">
                <button type="button" class="faq-question">
                    <span>
                        <?= ($index + 1) . ". " . htmlspecialchars($item['pertanyaan']) ?>
                    </span>
                    <span>+</span>
                </button>

                <div class="faq-answer">
                    <?= htmlspecialchars($item['jawaban']) ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="bottom-info">
            <h3>Belum Menemukan Jawaban?</h3>
            <p>
                Kunjungi halaman bantuan untuk mendapatkan
                informasi lebih lanjut mengenai Kindora.
            </p>
            <a href="bantuan.php">Kembali ke Bantuan →</a>
        </div>

    </div>

</div>

<script>
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');

        question.addEventListener('click', () => {
            const isActive = item.classList.contains('active');

            faqItems.forEach(otherItem => {
                otherItem.classList.remove('active');
                otherItem.querySelector('.faq-question span:last-child').textContent = '+';
            });

            if (!isActive) {
                item.classList.add('active');
                item.querySelector('.faq-question span:last-child').textContent = '−';
            }
        });
    });
</script>

</body>
</html>
