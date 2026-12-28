<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Barang - Kindora</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    background: #f3f8ed;
    color: #174c3b;
    overflow-x: hidden;
}

/* APP CONTAINER */

.app-container {
    width: 100%;
    max-width: 490px;
    min-height: 100vh;
    margin: auto;
    background: #fbfcf2;
    position: relative;
    padding-bottom: 115px;
    box-shadow: 0 0 20px rgba(0, 70, 40, 0.06);
}

/* HEADER */

.header {
    height: 125px;
    padding: 65px 22px 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fbfcf2;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

.back-button {
    border: none;
    background: transparent;
    color: #086b48;
    font-size: 38px;
    line-height: 1;
    cursor: pointer;
    text-decoration: none;
}

.header h1 {
    font-size: 29px;
    font-weight: 750;
    color: #08734d;
}

.notification {
    position: relative;
    border: none;
    background: transparent;
    color: #086b48;
    font-size: 29px;
    cursor: pointer;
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

/* MAIN CONTENT */

.content {
    padding: 12px 22px 25px;
}

/* PRODUCT IMAGE */

.product-gallery {
    width: 100%;
    height: 215px;
    position: relative;
    border-radius: 17px;
    overflow: hidden;
    background: #eeeae1;
}

.product-gallery img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.status-badge {
    position: absolute;
    top: 10px;
    right: 5px;
    background: #087b55;
    color: white;
    padding: 9px 17px;
    border-radius: 25px;
    font-size: 15px;
    font-weight: 600;
}

.gallery-dots {
    display: flex;
    justify-content: center;
    gap: 9px;
    margin: 10px 0 5px;
}

.gallery-dots span {
    width: 10px;
    height: 10px;
    background: #bfd6c5;
    border-radius: 50%;
}

.gallery-dots span.active {
    background: #087b55;
}

/* PRODUCT TITLE */

.product-title {
    margin: 0 2px 14px;
}

.product-title h2 {
    color: #123e36;
    font-size: 25px;
    font-weight: 750;
    margin-bottom: 10px;
}

.category {
    display: flex;
    align-items: center;
    gap: 13px;
    color: #52766b;
    font-size: 16px;
}

.category-icon {
    color: #087b55;
    font-size: 24px;
}

/* CONDITION AND STOCK */

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin: 18px 0 21px;
}

.info-box {
    min-height: 60px;
    border: 1px solid #d4e8d5;
    border-radius: 17px;
    background: #f1f6e9;
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 8px 11px;
}

.info-icon {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #dcefdc;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #087b55;
    font-size: 25px;
}

.info-text span {
    display: block;
    font-size: 14px;
    color: #52766b;
    margin-bottom: 2px;
}

.info-text strong {
    font-size: 16px;
    color: #164b3b;
}

/* SECTION TITLE */

.section-title {
    display: flex;
    align-items: center;
    gap: 13px;
    color: #164b3b;
    font-size: 17px;
    font-weight: 700;
    margin: 18px 4px 7px;
}

.section-title .icon {
    font-size: 23px;
    color: #087b55;
}

/* DESCRIPTION */

.description-box {
    background: #f1f6e9;
    border: 1px solid #d6e9d6;
    border-radius: 17px;
    padding: 11px 15px;
    color: #52766b;
    font-size: 15px;
    line-height: 1.42;
    margin-bottom: 12px;
}

/* LOCATION */

.location-section {
    border-top: 1px solid #dcebdd;
    border-bottom: 1px solid #dcebdd;
    padding: 13px 5px;
    display: flex;
    align-items: center;
    gap: 15px;
    cursor: pointer;
}

.location-icon {
    font-size: 27px;
    color: #087b55;
}

.location-info {
    flex: 1;
}

.location-info strong {
    display: block;
    font-size: 16px;
    color: #183e37;
    margin-bottom: 4px;
}

.location-info span {
    color: #52766b;
    font-size: 15px;
}

.location-arrow {
    font-size: 30px;
    color: #087b55;
}

/* DONOR INFORMATION */

.donor-section {
    margin-top: 10px;
}

.donor-card {
    display: flex;
    align-items: center;
    gap: 13px;
    background: #f1f6e9;
    border: 1px solid #d0e5d2;
    border-radius: 17px;
    padding: 11px 13px;
}

.donor-photo {
    width: 75px;
    height: 75px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #dcebdd;
    overflow: hidden;
}

.donor-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.donor-details {
    min-width: 0;
}

.donor-name {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
    margin-bottom: 7px;
}

.donor-name strong {
    color: #153e38;
    font-size: 16px;
}

.donor-label {
    background: #d8efd5;
    color: #08734d;
    font-size: 12px;
    padding: 4px 10px;
    border-radius: 20px;
}

.donor-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #52766b;
    margin-top: 5px;
}

.donor-meta span:first-child {
    color: #087b55;
    font-size: 16px;
}

/* APPLY BUTTON */

.apply-button {
    width: 100%;
    height: 62px;
    margin-top: 27px;
    border: none;
    border-radius: 35px;
    background: linear-gradient(110deg, #086344, #087b55);
    color: white;
    font-size: 20px;
    font-weight: 650;
    cursor: pointer;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    box-shadow: 0 3px 8px rgba(0, 90, 55, 0.08);
}

.apply-button:hover {
    background: #075e42;
}

/* BOTTOM NAVIGATION */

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

/* RESPONSIVE */

@media (max-width: 390px) {
    .header {
        padding-left: 17px;
        padding-right: 17px;
    }

    .header h1 {
        font-size: 24px;
    }

    .content {
        padding-left: 17px;
        padding-right: 17px;
    }

    .product-gallery {
        height: 195px;
    }

    .info-grid {
        gap: 8px;
    }

    .info-box {
        padding: 7px;
        gap: 7px;
    }

    .info-icon {
        width: 36px;
        height: 36px;
    }

    .info-text span {
        font-size: 12px;
    }

    .info-text strong {
        font-size: 14px;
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

            <h1>Detail Barang</h1>

        </div>

        <button class="notification"
                onclick="showNotification()">
            🔔
        </button>

    </header>


    <main class="content">

        <p id="pesanError" style="display:none; text-align:center; padding:30px 10px; color:#52766b;"></p>

        <!-- FOTO BARANG -->
        <div class="product-gallery">

            <img id="gambarBarang" alt="Foto Barang" style="display:none;">

            <div id="gambarFallback" style="height:100%; display:flex; align-items:center; justify-content:center; font-size:70px;">📦</div>

            <span class="status-badge" id="statusBarang">
                Memuat...
            </span>

        </div>

        <!-- DOT FOTO -->
        <div class="gallery-dots">
            <span class="active"></span>
            <span></span>
            <span></span>
        </div>


        <!-- NAMA BARANG -->
        <section class="product-title">

            <h2 id="namaBarang">
                Memuat...
            </h2>

            <div class="category">
                <span class="category-icon">🏷️</span>

                <span id="kategoriBarang">
                    Kategori: -
                </span>
            </div>

        </section>


        <!-- KONDISI DAN STOK -->
        <div class="info-grid">

            <div class="info-box">

                <div class="info-icon">
                    🛡
                </div>

                <div class="info-text">
                    <span>Kondisi</span>
                    <strong id="kondisiBarang">
                        -
                    </strong>
                </div>

            </div>

            <div class="info-box">

                <div class="info-icon">
                    📅
                </div>

                <div class="info-text">
                    <span>Diupload</span>
                    <strong id="tanggalBarang">
                        -
                    </strong>
                </div>

            </div>

        </div>


        <!-- DESKRIPSI BARANG -->
        <div class="section-title">

            <span class="icon">▤</span>

            <span>Deskripsi Barang</span>

        </div>

        <div class="description-box" id="deskripsiBarang">
            Memuat...
        </div>


        <!-- LOKASI DONASI -->
        <div class="location-section"
             onclick="showLocation()">

            <span class="location-icon">📍</span>

            <div class="location-info">

                <strong>Lokasi Donasi</strong>

                <span id="lokasiBarang">
                    -
                </span>

            </div>

            <span class="location-arrow">›</span>

        </div>


        <!-- INFORMASI DONATUR -->
        <section class="donor-section">

            <div class="section-title">

                <span class="icon">♟</span>

                <span>Informasi Donatur</span>

            </div>

            <div class="donor-card">

                <div class="donor-photo">
                    <span style="font-size:48px;display:flex;align-items:center;justify-content:center;height:100%">👩🏻</span>
                </div>

                <div class="donor-details">

                    <div class="donor-name">

                        <strong id="namaDonatur">
                            -
                        </strong>

                        <span class="donor-label">
                            Donatur
                        </span>

                    </div>

                    <div class="donor-meta">

                        <span>✉</span>

                        <span id="emailDonatur">
                            -
                        </span>

                    </div>

                    <div class="donor-meta">

                        <span>📱</span>

                        <span id="teleponDonatur">
                            -
                        </span>

                    </div>


                </div>

            </div>

        </section>


        <!-- TOMBOL AJUKAN -->
         <a href="#" id="tombolAjukan"
            class="apply-button">

            <span>➤</span>

            <span>Ajukan Barang</span>

        </a>

    </main>


    <!-- BOTTOM NAVIGATION -->
    <nav class="bottom-nav">

        <a href="../menu beranda/beranda.php"
           class="nav-item">

            <span class="nav-icon">⌂</span>
            <span>Beranda</span>

        </a>

        <a href="../menu katalog/katalog.php"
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

const API_BASE = "https://kindora-tau.vercel.app/api";

const LABEL_KONDISI = {
    "baru": "Baru",
    "baik": "Baik",
    "layak_pakai": "Layak Pakai"
};

const LABEL_STATUS = {
    "tersedia": "Tersedia",
    "dalam_proses": "Dalam Proses",
    "sudah_didonasi": "Sudah Didonasikan"
};

let lokasiBarang = "";

// NOTIFIKASI
function showNotification() {
    alert("Belum ada notifikasi baru.");
}

// LOKASI
function showLocation() {
    alert("Lokasi donasi: " + (lokasiBarang || "-"));
}

function tampilError(pesan) {
    const elemen = document.getElementById("pesanError");
    elemen.textContent = pesan;
    elemen.style.display = "block";
    document.getElementById("statusBarang").textContent = "-";
    document.getElementById("namaBarang").textContent = "Detail Barang";
    document.getElementById("deskripsiBarang").textContent = "-";
    const tombol = document.getElementById("tombolAjukan");
    tombol.style.opacity = "0.6";
    tombol.style.pointerEvents = "none";
}

async function muatDetail() {
    const id = new URLSearchParams(location.search).get("id");

    if (!id || !/^\d+$/.test(id)) {
        tampilError("Barang tidak ditemukan.");
        return;
    }

    try {
        const response = await fetch(API_BASE + "/donasi/" + id);
        const hasil = await response.json();

        if (!hasil.success) {
            tampilError(hasil.message || "Barang tidak ditemukan.");
            return;
        }

        const barang = hasil.data;

        document.title = barang.nama_barang + " - Kindora";
        document.getElementById("namaBarang").textContent = barang.nama_barang;
        document.getElementById("kategoriBarang").textContent =
            "Kategori: " + (barang.nama_kategori || "-");
        document.getElementById("statusBarang").textContent =
            LABEL_STATUS[barang.status_donasi] || barang.status_donasi;
        document.getElementById("kondisiBarang").textContent =
            LABEL_KONDISI[barang.kondisi_barang] || barang.kondisi_barang || "-";
        document.getElementById("tanggalBarang").textContent =
            new Date(barang.tanggal_dibuat).toLocaleDateString("id-ID", {
                day: "numeric", month: "short", year: "numeric"
            });
        document.getElementById("deskripsiBarang").textContent =
            barang.deskripsi_barang || "Tidak ada deskripsi.";
        lokasiBarang = barang.lokasi_barang || "";
        document.getElementById("lokasiBarang").textContent = lokasiBarang || "-";

        if (barang.gambar_barang) {
            const gambar = document.getElementById("gambarBarang");
            gambar.src = barang.gambar_barang;
            gambar.alt = barang.nama_barang;
            gambar.style.display = "block";
            gambar.onerror = () => {
                gambar.style.display = "none";
                document.getElementById("gambarFallback").style.display = "flex";
            };
            document.getElementById("gambarFallback").style.display = "none";
        }

        if (barang.pemilik) {
            document.getElementById("namaDonatur").textContent =
                barang.pemilik.nama_lengkap || "-";
            document.getElementById("emailDonatur").textContent =
                barang.pemilik.email || "-";
            document.getElementById("teleponDonatur").textContent =
                barang.pemilik.nomor_telepon || "-";
        }

        const tombol = document.getElementById("tombolAjukan");
        if (barang.status_donasi === "tersedia") {
            tombol.href = "ajukan%20barang.php?id=" + barang.id;
        } else {
            tombol.querySelector("span:last-child").textContent =
                LABEL_STATUS[barang.status_donasi] || "Tidak Tersedia";
            tombol.style.opacity = "0.6";
            tombol.style.pointerEvents = "none";
        }
    } catch (e) {
        tampilError("Gagal memuat detail barang. Periksa koneksi lalu muat ulang halaman.");
    }
}

muatDetail();

</script>

</body>
</html>
