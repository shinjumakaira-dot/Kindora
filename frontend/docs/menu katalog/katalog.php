<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Katalog - Kindora</title>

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
    background: #fbfbed;
    padding-bottom: 120px;
    position: relative;
    box-shadow: 0 0 25px rgba(0,0,0,.06);
}

/* HEADER */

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
    position: absolute;
    left: 50%;
    top: 65%;
    transform: translate(-50%, -50%);
    margin: 0;
    text-align: center;
    white-space: nowrap;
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

.header h1 {
    font-size: 40px;
    color: #086443;
    font-weight: 700;
}

.notification {
    border: 0;
    background: transparent;
    color: #086443;
    font-size: 29px;
    cursor: pointer;
    position: relative;
}

.notification:after {
    content: "";
    position: absolute;
    width: 11px;
    height: 11px;
    background: #e74d36;
    border-radius: 50%;
    top: 2px;
    right: 0;
}

/* SEARCH */

.search-area {
    padding: 12px 17px 5px;
}

.search-box {
    height: 54px;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 0 18px;
    border: 1.5px solid #a7b9a1;
    border-radius: 35px;
    background: #fff;
}

.search-icon {
    font-size: 27px;
    color: #075c43;
}

.search-box input {
    border: 0;
    outline: 0;
    background: transparent;
    width: 100%;
    font-size: 18px;
    color: #123d30;
}

.search-box input::placeholder {
    color: #888;
}

/* CATEGORY */

.category-wrapper {
    padding: 12px 13px 20px;
    overflow: hidden;
}

.category-list {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    scrollbar-width: none;
}

.category-list::-webkit-scrollbar {
    display: none;
}

.category-btn {
    flex-shrink: 0;
    border: 0;
    border-radius: 25px;
    padding: 13px 17px;
    background: #e3ead8;
    color: #164b37;
    font-size: 14px;
    cursor: pointer;
}

.category-btn.active {
    background: #086344;
    color: #fff;
}

/* SECTION */

.section-heading {
    padding: 4px 17px 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-heading h2 {
    font-size: 26px;
    color: #111;
    font-weight: 700;
}

.sort-area {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #075c43;
}

.sort-icon {
    font-size: 24px;
}

.sort-area select {
    border: 0;
    outline: 0;
    background: transparent;
    color: #075c43;
    font-size: 15px;
    cursor: pointer;
}

/* PRODUCT GRID */

.product-grid {
    padding: 0 13px 20px;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

.product-card {
    border: 1.5px solid #cbd6bd;
    border-radius: 17px;
    padding: 6px;
    background: #fbfbed;
    min-width: 0;
    overflow: hidden;
}

.product-link {
    display: block;
    color: inherit;
    text-decoration: none;
    border-radius: 12px;
    cursor: pointer;
}

.product-link:focus-visible,
.apply-btn:focus-visible {
    outline: 3px solid #e2a94b;
    outline-offset: 3px;
}

.image-wrapper {
    height: 128px;
    position: relative;
    border-radius: 11px;
    overflow: hidden;
    background: #eae9df;
}

.image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.status {
    position: absolute;
    top: 7px;
    right: 0;
    padding: 6px 10px;
    border-radius: 20px 0 0 20px;
    background: #086344;
    color: white;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.product-name {
    font-size: 17px;
    font-weight: 700;
    color: #111;
    margin: 8px 5px 5px;
    min-height: 22px;
}

.product-detail {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 5px 6px;
    color: #40584d;
    font-size: 14px;
}

.detail-icon {
    color: #086344;
    font-size: 19px;
    font-weight: bold;
    width: 18px;
    flex-shrink: 0;
}

/* BUTTON AJUKAN */

.apply-btn {
    width: 100%;
    height: 40px;
    border: 0;
    border-radius: 25px;
    background: linear-gradient(100deg, #08734d, #07583e);
    color: white;
    font-size: 15px;
    font-weight: 600;
    margin-top: 7px;
    cursor: pointer;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 9px;
    text-decoration: none;
}

.apply-btn:hover {
    background: #064b36;
}

.empty-message {
    display: none;
    text-align: center;
    padding: 35px 15px;
    color: #668475;
    grid-column: 1/-1;
}

/* FOOTER / BOTTOM NAVIGATION */

.bottom-nav {
    position: fixed;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    max-width: 500px;
    height: 90px;
    background: linear-gradient(110deg, #086344, #087b55);
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    align-items: center;
    padding: 8px 5px 13px;
    z-index: 99999;
}

.nav-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;
    color: #dceee4;
    text-decoration: none;
    font-size: 14px;
    position: relative;
}

.nav-icon {
    font-size: 25px;
    line-height: 1;
}

.nav-item.active {
    color: #fff;
    font-weight: 700;
}

.nav-item.active:after {
    content: "";
    position: absolute;
    width: 75%;
    height: 4px;
    background: #fff;
    border-radius: 5px;
    bottom: -10px;
}

/* RESPONSIVE */

@media(min-width:600px) {
    body {
        padding: 20px 0;
    }

    .app-container {
        border-radius: 25px 25px 0 0;
        overflow: hidden;
        min-height: calc(100vh - 20px);
    }

    .bottom-nav {
        bottom: 0px !important;
        border-radius: 0 0 25px 25px;
    }
}

@media(max-width:380px) {
    .header h1 {
        font-size: 29px;
    }

    .section-heading h2 {
        font-size: 21px;
    }

    .product-name {
        font-size: 14px;
    }

    .product-detail {
        font-size: 12px;
        gap: 5px;
    }

    .image-wrapper {
        height: 110px;
    }

    .category-btn {
        padding: 11px 14px;
        font-size: 12px;
    }
}
</style>
</head>

<body>

<div class="app-container">

    <!-- HEADER -->
    <header class="header">

        <img
            src="../../assets/logonew.png"
            alt="Logo Kindora"
            class="brand-logo"
        >

        <h1>Katalog</h1>

        <button
            class="notification"
            type="button"
            onclick="showNotification()"
            aria-label="Notifikasi"
        >
            🔔
        </button>

    </header>

    <!-- SEARCH -->
    <div class="search-area">

        <div class="search-box">
            <span class="search-icon">⌕</span>

            <input
                type="text"
                id="searchInput"
                placeholder="Cari barang donasi..."
                oninput="filterProducts()"
            >
        </div>

    </div>

    <!-- CATEGORY -->
    <div class="category-wrapper">

        <div class="category-list" id="categoryList"></div>

    </div>

    <!-- HEADING -->
    <div class="section-heading">

        <h2>Daftar Barang Donasi</h2>

        <div class="sort-area">
            <span class="sort-icon">☷</span>

            <select id="sortSelect" onchange="sortProducts()">
                <option value="terbaru">Terbaru</option>
                <option value="terlama">Terlama</option>
                <option value="nama">Nama A-Z</option>
            </select>
        </div>

    </div>

    <!-- DAFTAR BARANG -->
    <section class="product-grid" id="productGrid">

        <p class="empty-message" id="emptyMessage" style="display:block;">
            Memuat katalog...
        </p>

    </section>

    <!-- FOOTER -->
    <nav class="bottom-nav">

        <a href="../menu beranda/beranda.php" class="nav-item">
            <span class="nav-icon">⌂</span>
            <span>Beranda</span>
        </a>

        <a href="katalog.php" class="nav-item active">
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

</div>

<script>

const API_BASE = "https://kindora-tau.vercel.app/api";

const LABEL_KONDISI = {
    "baru": "Baru",
    "baik": "Baik",
    "layak_pakai": "Layak Pakai"
};

// Keadaan filter saat ini
let kategoriTerpilih = null; // null = Semua
let daftarKategori = [];
let timerCari = null;

function escapeHtml(teks) {
    return String(teks ?? "")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
}

function kartuBarang(item) {
    const nama = escapeHtml(item.nama_barang);
    const gambar = item.gambar_barang
        ? `<img src="${escapeHtml(item.gambar_barang)}" alt="${nama}" onerror="this.style.display='none'">`
        : "";
    return `
        <article class="product-card">
            <a class="product-link" href="detail barang.php?id=${item.id}">
                <div class="image-wrapper">
                    ${gambar}
                    <span class="status">✓ Tersedia</span>
                </div>
                <h3 class="product-name">${nama}</h3>
                <div class="product-detail">
                    <span class="detail-icon">🏷️</span>
                    <span>${escapeHtml(item.nama_kategori || "-")}</span>
                </div>
                <div class="product-detail">
                    <span class="detail-icon">📍</span>
                    <span>${escapeHtml(item.lokasi_barang || "-")}</span>
                </div>
                <div class="product-detail">
                    <span class="detail-icon">📦</span>
                    <span>Kondisi: ${escapeHtml(LABEL_KONDISI[item.kondisi_barang] || item.kondisi_barang || "-")}</span>
                </div>
            </a>
            <a href="ajukan%20barang.php?id=${item.id}" class="apply-btn">
                <span>➤</span>
                Ajukan
            </a>
        </article>
    `;
}

// Muat daftar barang dari API sesuai pencarian, kategori, dan urutan
async function muatBarang() {
    const grid = document.getElementById("productGrid");
    const kosong = document.getElementById("emptyMessage");
    const kataKunci = document.getElementById("searchInput").value.trim();
    const urutan = document.getElementById("sortSelect").value;

    const params = new URLSearchParams();
    if (kataKunci) params.set("q", kataKunci);
    if (kategoriTerpilih !== null) params.set("kategori_id", kategoriTerpilih);
    // Urutan nama tidak ada di API, diurutkan di sini setelah data diambil
    params.set("sort", urutan === "terlama" ? "terlama" : "terbaru");
    params.set("limit", "100");

    try {
        const response = await fetch(API_BASE + "/donasi?" + params.toString());
        const hasil = await response.json();
        if (!hasil.success) throw new Error(hasil.message || "Gagal memuat katalog");

        let barang = hasil.data || [];
        if (urutan === "nama") {
            barang = barang.slice().sort((a, b) =>
                a.nama_barang.localeCompare(b.nama_barang));
        }

        grid.querySelectorAll(".product-card").forEach(kartu => kartu.remove());
        kosong.insertAdjacentHTML("beforebegin", barang.map(kartuBarang).join(""));
        kosong.textContent = "Barang donasi tidak ditemukan.";
        kosong.style.display = barang.length === 0 ? "block" : "none";
    } catch (e) {
        kosong.textContent = "Gagal memuat katalog. Periksa koneksi lalu muat ulang halaman.";
        kosong.style.display = "block";
    }
}

// PENCARIAN BARANG, tunggu sebentar setelah berhenti mengetik
function filterProducts() {
    clearTimeout(timerCari);
    timerCari = setTimeout(muatBarang, 400);
}

// FILTER KATEGORI
function filterCategory(button, kategoriId) {
    kategoriTerpilih = kategoriId;

    document.querySelectorAll(".category-btn").forEach(btn => {
        btn.classList.remove("active");
    });

    button.classList.add("active");

    muatBarang();
}

// SORTING BARANG
function sortProducts() {
    muatBarang();
}

// Tombol kategori dari API, plus pilihan awal dari ?kategori= di URL
async function muatKategori() {
    const wadah = document.getElementById("categoryList");
    try {
        const response = await fetch(API_BASE + "/kategori");
        const hasil = await response.json();
        if (!hasil.success) throw new Error(hasil.message || "Gagal memuat kategori");
        daftarKategori = hasil.data || [];
    } catch (e) {
        daftarKategori = [];
    }

    const dariUrl = new URLSearchParams(location.search).get("kategori");
    const cocok = daftarKategori.find(k =>
        dariUrl && k.nama_kategori.toLowerCase() === dariUrl.toLowerCase());
    kategoriTerpilih = cocok ? cocok.id : null;

    const tombol = [{ id: null, nama_kategori: "Semua" }, ...daftarKategori];
    wadah.innerHTML = tombol.map(item => `
        <button type="button"
            class="category-btn ${item.id === kategoriTerpilih ? "active" : ""}"
            onclick="filterCategory(this, ${item.id === null ? "null" : item.id})">
            ${escapeHtml(item.nama_kategori)}
        </button>
    `).join("");
}

// NOTIFIKASI
function showNotification() {
    alert("Belum ada notifikasi baru.");
}

muatKategori().then(muatBarang);

</script>

</body>
</html>
