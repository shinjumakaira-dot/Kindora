
<?php
session_start();

// ======================================
// DATA BARANG DONASI
// ======================================

$daftarBarang = [
    [
        "nama" => "Tas Ransel Anak",
        "kategori" => "Perlengkapan Sekolah",
        "kondisi" => "Baik",
        "stok" => "5 pcs",
        "status" => "Tersedia",
        "gambar" => "../../assets/tas-ransel.jpg"
    ],
    [
        "nama" => "Seragam Sekolah",
        "kategori" => "Pakaian",
        "kondisi" => "Baik",
        "stok" => "10 set",
        "status" => "Tersedia",
        "gambar" => "../../assets/seragam.png"
    ],
    [
        "nama" => "Buku Pelajaran",
        "kategori" => "Buku",
        "kondisi" => "Baik",
        "stok" => "15 pcs",
        "status" => "Tersedia",
        "gambar" => "../../assets/buku.jpg"
    ],
    [
        "nama" => "Sepatu Sekolah",
        "kategori" => "Perlengkapan Sekolah",
        "kondisi" => "Baik",
        "stok" => "8 pasang",
        "status" => "Tersedia",
        "gambar" => "../../assets/sepatu.jpg"
    ],
    [
        "nama" => "Jaket Anak",
        "kategori" => "Pakaian",
        "kondisi" => "Baik",
        "stok" => "6 pcs",
        "status" => "Tersedia",
        "gambar" => "../../assets/jaket.webp"
    ],
    [
        "nama" => "Boneka Teddy Bear",
        "kategori" => "Mainan",
        "kondisi" => "Baik",
        "stok" => "4 pcs",
        "status" => "Tersedia",
        "gambar" => "../../assets/boneka.jpg"
    ]
];

// ======================================
// MENGAMBIL ID BARANG DARI KATALOG
// ======================================

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (!isset($daftarBarang[$id])) {
    http_response_code(404);
    exit("Barang tidak ditemukan. Silakan kembali ke katalog.");
}

$barang = $daftarBarang[$id];

// ======================================
// PROSES PENGAJUAN SEMENTARA
// ======================================

$pesan = "";
$berhasil = false;

$alasan = "";
$nama = "";
$telepon = "";
$alamat = "";
$kode_pos = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $alasan = trim($_POST["alasan"] ?? "");
    $nama = trim($_POST["nama"] ?? "");
    $telepon = trim($_POST["telepon"] ?? "");
    $alamat = trim($_POST["alamat"] ?? "");
    $kode_pos = trim($_POST["kode_pos"] ?? "");

    if (
        $alasan === "" ||
        $nama === "" ||
        $telepon === "" ||
        $alamat === ""
    ) {
        $pesan = "Mohon lengkapi semua data yang wajib diisi.";
    } elseif (mb_strlen($alasan) > 500) {
        $pesan = "Alasan maksimal 500 karakter.";
    } else {

        $_SESSION["pengajuan"][] = [
            "id_barang" => $id,
            "nama_barang" => $barang["nama"],
            "alasan" => $alasan,
            "nama_penerima" => $nama,
            "telepon" => $telepon,
            "alamat" => $alamat,
            "kode_pos" => $kode_pos,
            "tanggal" => date("Y-m-d H:i:s"),
            "status" => "Menunggu Persetujuan"
        ];

        $berhasil = true;
        $pesan = "Pengajuan berhasil dikirim!";

        $alasan = "";
        $nama = "";
        $telepon = "";
        $alamat = "";
        $kode_pos = "";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Ajukan Barang - Kindora</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    background: #f3f8ee;
    color: #164b3b;
    overflow-x: hidden;
}

.app-container {
    width: 100%;
    max-width: 490px;
    min-height: 100vh;
    margin: auto;
    background: #fbfcf2;
    position: relative;
    padding-bottom: 125px;
    box-shadow: 0 0 20px rgba(0,70,40,0.06);
}

.header {
    height: 125px;
    padding: 48px 19px 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fbfcf2;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}

.back-button {
    color: #086b48;
    text-decoration: none;
    font-size: 39px;
    line-height: 1;
    font-weight: 400;
}

.brand-logo {
    width: 59px;
    height: 59px;
    object-fit: contain;
    flex-shrink: 0;
}

.header {
    height: 145px;
    width: 100%;
    box-sizing: border-box;
    padding: 65px 24px 15px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #f8f8e8;
    position: relative;
}

.header h1 {
    font-size: 29px;
    color: #086443;
    font-weight: 700;
    position: absolute;
    left: 32%;
    top: 69%;
    transform: translate(-50%, -50%);
    margin: 0;
    text-align: left;
    white-space: nowrap;
}

.notification {
    position: relative;
    border: none;
    background: transparent;
    color: #086b48;
    font-size: 28px;
    cursor: pointer;
    flex-shrink: 0;
}

.notification::after {
    content: "";
    position: absolute;
    width: 11px;
    height: 11px;
    background: #e85b43;
    border-radius: 50%;
    top: 1px;
    right: 0;
}

.content {
    padding: 15px 20px 25px;
}

.product-card {
    min-height: 119px;
    background: #eef6e9;
    border: 1px solid #d5e8d3;
    border-radius: 17px;
    padding: 13px;
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
}

.product-image {
    width: 99px;
    height: 89px;
    border-radius: 13px;
    overflow: hidden;
    background: #e6e8dc;
    flex-shrink: 0;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-info {
    flex: 1;
    min-width: 0;
}

.product-info h2 {
    font-size: 17px;
    color: #153e38;
    font-weight: 700;
    margin-bottom: 7px;
}

.product-info p {
    color: #27977a;
    font-size: 15px;
    margin-top: 6px;
}

.status {
    background: #3caf77;
    color: white;
    border-radius: 25px;
    padding: 6px 13px;
    font-size: 13px;
    white-space: nowrap;
    align-self: flex-start;
    margin-top: 5px;
}

.form-section {
    border: 1px solid #d6ead8;
    border-radius: 16px;
    padding: 9px;
    margin-bottom: 15px;
    background: rgba(255,255,255,0.15);
}

.section-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 7px;
}

.section-icon {
    width: 37px;
    height: 37px;
    border-radius: 50%;
    background: #087b55;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}

.section-heading h3 {
    font-size: 15px;
    font-weight: 700;
    color: #194c40;
}

.required {
    color: #e85b43;
}

.textarea-box {
    position: relative;
}

.textarea-box textarea {
    width: 100%;
    height: 114px;
    resize: none;
    border: 1.5px solid #d3e8d6;
    border-radius: 15px;
    outline: none;
    background: transparent;
    padding: 13px;
    padding-bottom: 29px;
    font-size: 15px;
    color: #315e50;
}

.textarea-box textarea::placeholder {
    color: #a2b9b9;
}

.textarea-box textarea:focus,
.input-box:focus-within {
    border-color: #3aa77c;
}

.char-count {
    position: absolute;
    right: 11px;
    bottom: 9px;
    font-size: 12px;
    color: #8aa9a4;
}

.address-section {
    padding: 10px;
}

.address-section .section-heading {
    margin-bottom: 10px;
}

.input-box {
    min-height: 70px;
    border: 1.5px solid #d3e8d6;
    border-radius: 16px;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 10px 13px;
    margin-bottom: 11px;
}

.input-icon {
    width: 32px;
    flex-shrink: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #087b55;
    font-size: 23px;
}

.input-content {
    flex: 1;
    min-width: 0;
}

.input-content label {
    display: block;
    font-size: 13px;
    color: #27977a;
    margin-bottom: 5px;
}

.input-content input,
.input-content textarea {
    display: block;
    width: 100%;
    border: none;
    outline: none;
    background: transparent;
    font-size: 13px;
    color: #315e50;
    font-family: inherit;
}

.input-content input::placeholder,
.input-content textarea::placeholder {
    color: #a2b9b9;
}

.input-content textarea {
    resize: none;
    min-height: 38px;
    line-height: 1.5;
}

.submit-button {
    width: 100%;
    height: 64px;
    margin-top: 0;
    border: none;
    border-radius: 35px;
    background: linear-gradient(110deg, #086344, #087b55);
    color: white;
    font-size: 19px;
    font-weight: 650;
    cursor: pointer;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    box-shadow: 0 3px 8px rgba(0,90,55,0.08);
}

.submit-button:hover {
    background: #075e42;
}

.submit-button span {
    font-size: 24px;
}

.alert {
    padding: 12px;
    border-radius: 12px;
    margin-bottom: 14px;
    font-size: 14px;
    text-align: center;
}

.alert.success {
    background: #e0f3e5;
    color: #08734d;
    border: 1px solid #b9dfc4;
}

.alert.error {
    background: #fff0ec;
    color: #c34b35;
    border: 1px solid #f0c9bf;
}

.bottom-nav {
    position: fixed;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    max-width: 490px;
    height: 102px;
    background: linear-gradient(110deg, #086344, #087b55);
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    align-items: center;
    padding: 8px 5px 12px;
    z-index: 9999;
}

.nav-item {
    text-decoration: none;
    color: #e4f4e8;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 5px;
    font-size: 15px;
    position: relative;
}

.nav-icon {
    font-size: 29px;
    line-height: 1.2;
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
    bottom: -10px;
}

@media (max-width: 390px) {

    .header {
        padding-left: 14px;
        padding-right: 14px;
    }

    .header h1 {
        font-size: 21px;
    }

    .brand-logo {
        width: 110px;
        height: 110px;
    }

    .content {
        padding-left: 15px;
        padding-right: 15px;
    }

    .product-image {
        width: 85px;
        height: 85px;
    }

    .product-info h2 {
        font-size: 15px;
    }

    .product-info p {
        font-size: 13px;
    }

    .status {
        font-size: 11px;
        padding: 6px 9px;
    }

    .section-heading h3 {
        font-size: 13px;
    }

    .nav-item {
        font-size: 13px;
    }

    .nav-icon {
        font-size: 26px;
    }
}

</style>
</head>

<body>

<div class="app-container">

    <!-- HEADER -->

    <header class="header">

        <div class="header-left">
            <a href="../menu katalog/katalog.php"
               class="back-button">
                ‹
            </a>

            <h1>Ajukan Barang</h1>

        </div>

        <button class="notification"
                type="button"
                onclick="showNotification()">
            🔔
        </button>

    </header>

    <main class="content">

        <?php if ($pesan !== ""): ?>

            <div class="alert <?= $berhasil ? 'success' : 'error' ?>">
                <?= htmlspecialchars($pesan) ?>
            </div>

        <?php endif; ?>

        <!-- INFORMASI BARANG -->

        <div class="product-card">

            <div class="product-image">

                <img
                    src="<?= htmlspecialchars($barang['gambar']) ?>"
                    alt="<?= htmlspecialchars($barang['nama']) ?>"
                >

            </div>

            <div class="product-info">

                <h2>
                    <?= htmlspecialchars($barang['nama']) ?>
                </h2>

                <p>
                    Kategori: <?= htmlspecialchars($barang['kategori']) ?>
                </p>

                <p>
                    Kondisi: <?= htmlspecialchars($barang['kondisi']) ?>
                </p>

            </div>

            <span class="status">
                <?= htmlspecialchars($barang['status']) ?>
            </span>

        </div>

        <!-- FORM PENGAJUAN -->

        <form method="POST" action="ajukan%20barang.php?id=<?= $id ?>">

            <section class="form-section">

                <div class="section-heading">

                    <div class="section-icon">
                        👤
                    </div>

                    <h3>
                        Alasan Membutuhkan Barang
                        <span class="required">*</span>
                    </h3>

                </div>

                <div class="textarea-box">

                    <textarea
                        name="alasan"
                        id="alasan"
                        maxlength="500"
                        placeholder="Ceritakan alasan Anda membutuhkan barang ini..."
                        required
                    ><?= htmlspecialchars($alasan) ?></textarea>

                    <span class="char-count">
                        <span id="charCount"><?= mb_strlen($alasan) ?></span>/500
                    </span>

                </div>

            </section>

            <section class="form-section address-section">

                <div class="section-heading">

                    <div class="section-icon">
                        📍
                    </div>

                    <h3>
                        Detail Alamat Penerima
                        <span class="required">*</span>
                    </h3>

                </div>

                <!-- NAMA PENERIMA -->

                <div class="input-box">

                    <div class="input-icon">
                        <span>👤</span>
                    </div>

                    <div class="input-content">

                        <label>Nama Penerima</label>

                        <input
                            type="text"
                            name="nama"
                            placeholder="Masukkan nama lengkap"
                            value="<?= htmlspecialchars($nama) ?>"
                            required
                        >

                    </div>

                </div>

                <!-- NOMOR HP -->

                <div class="input-box">

                    <div class="input-icon">
                        <span>☎</span>
                    </div>

                    <div class="input-content">

                        <label>Nomor HP</label>

                        <input
                            type="tel"
                            name="telepon"
                            placeholder="Masukkan nomor HP aktif"
                            value="<?= htmlspecialchars($telepon) ?>"
                            required
                        >

                    </div>

                </div>

                <!-- ALAMAT LENGKAP -->

                <div class="input-box">

                    <div class="input-icon">
                        <span>📍</span>
                    </div>

                    <div class="input-content">

                        <label>Alamat Lengkap</label>

                        <textarea
                            name="alamat"
                            placeholder="Masukkan alamat lengkap (RT/RW, Desa/Kelurahan, Kecamatan, Kabupaten/Kota)"
                            required
                        ><?= htmlspecialchars($alamat) ?></textarea>

                    </div>

                </div>

                <!-- KODE POS -->

                <div class="input-box">

                    <div class="input-icon">
                        <span>◧</span>
                    </div>

                    <div class="input-content">

                        <label>Kode Pos</label>

                        <input
                            type="text"
                            name="kode_pos"
                            maxlength="5"
                            inputmode="numeric"
                            placeholder="Masukkan kode pos (opsional)"
                            value="<?= htmlspecialchars($kode_pos) ?>"
                        >

                    </div>

                </div>

            </section>

            <!-- TOMBOL KIRIM -->

            <button type="submit" class="submit-button">

                <span>➤</span>

                Kirim Pengajuan

            </button>

        </form>

    </main>

    <!-- BOTTOM NAVIGATION -->

    <nav class="bottom-nav">

        <a href="../menu beranda/beranda.php"
           class="nav-item">

            <span class="nav-icon">⌂</span>
            <span>Beranda</span>

        </a>

        <a href="katalog.php"
           class="nav-item active">

            <span class="nav-icon">⌕</span>
            <span>Katalog</span>

        </a>

        <a href="../menu donasi/donasi.php"
           class="nav-item">

            <span class="nav-icon">♡</span>
            <span>Donasi</span>

        </a>

        <a href="../menu pesan/pesan.php"
           class="nav-item">

            <span class="nav-icon">✉</span>
            <span>Pesan</span>

        </a>

        <a href="../menu profil/profil.php"
           class="nav-item">

            <span class="nav-icon">♙</span>
            <span>Profil</span>

        </a>

    </nav>

</div>

<script>

// NOTIFIKASI

function showNotification() {
    alert("Belum ada notifikasi baru.");
}

// HITUNG KARAKTER ALASAN

const alasan = document.getElementById("alasan");
const charCount = document.getElementById("charCount");

alasan.addEventListener("input", function() {
    charCount.textContent = this.value.length;
});

</script>

</body>
</html>
