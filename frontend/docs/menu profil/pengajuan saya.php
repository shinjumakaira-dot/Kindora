<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengajuan Saya - Kindora</title>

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
    padding-bottom: 120px;
    position: relative;
    box-shadow: 0 0 25px rgba(0,0,0,.06);
}

/* HEADER */
.header {
    height: 145px;
    padding: 55px 15px 10px;
    display: grid;
    grid-template-columns: 30px 70px minmax(0, 1fr) 30px;
    align-items: center;
    column-gap: 5px;
    background: #f8f9e9;
}

/* LOGO KINDORA */

.back-button {
    text-decoration: none;
    color: #086443;
    font-size: 27px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 40px;
}

.brand-logo {
    width: 85px;
    height: 85px;
    object-fit: contain;
    flex-shrink: 0;
    display: block;
}

/* JUDUL HEADER */
.header h1 {
    font-size: 32px;
    color: #086443;
    font-weight: 750;
    text-align: center;
    white-space: nowrap;
    transform: translateX(-10px);
}

/* NOTIFIKASI */
.notification {
    border: 0;
    background: transparent;
    color: #086443;
    font-size: 29px;
    cursor: pointer;
    justify-self: end;
}

/* CONTENT */
.content {
    padding: 15px 17px 30px;
}

.page-title {
    font-size: 23px;
    color: #123d30;
    margin-bottom: 7px;
}

.page-description {
    font-size: 14px;
    color: #668475;
    margin-bottom: 20px;
}

/* CARD PENGAJUAN */
.pengajuan-card {
    background: #fff;
    border: 1px solid #cce5d1;
    border-radius: 16px;
    padding: 16px;
    margin-bottom: 15px;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 13px;
}

.card-header h3 {
    font-size: 18px;
    color: #123d30;
}

.status {
    background: #fff1d6;
    color: #a66a00;
    border-radius: 20px;
    padding: 6px 10px;
    font-size: 11px;
    font-weight: 600;
    text-align: center;
}

.detail-row {
    margin-bottom: 9px;
    font-size: 14px;
    color: #526b60;
    line-height: 1.5;
}

.detail-row strong {
    color: #123d30;
}

.alasan {
    background: #f3f8ee;
    border-radius: 10px;
    padding: 11px;
    margin-top: 12px;
    font-size: 14px;
    color: #526b60;
    line-height: 1.5;
}

.tanggal {
    margin-top: 12px;
    font-size: 12px;
    color: #82958a;
    text-align: right;
}

/* EMPTY */
.empty-box {
    text-align: center;
    padding: 45px 20px;
    background: #fff;
    border: 1px dashed #b8d2bd;
    border-radius: 16px;
}

.empty-icon {
    font-size: 55px;
    margin-bottom: 12px;
}

.empty-box h3 {
    color: #086443;
    font-size: 19px;
    margin-bottom: 8px;
}

.empty-box p {
    color: #668475;
    font-size: 14px;
    line-height: 1.6;
}

/* BOTTOM NAVIGATION */
.bottom-nav {
    position: fixed;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    max-width: 480px;
    height: 102px;
    background: linear-gradient(110deg, #086344, #087b55);
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    align-items: center;
    padding: 8px 5px 13px;
    z-index: 100;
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
    font-size: 29px;
    line-height: 1;
}

.nav-item.active {
    color: #fff;
    font-weight: 700;
}

.nav-item.active::after {
    content: "";
    position: absolute;
    width: 75%;
    height: 4px;
    background: #fff;
    border-radius: 5px;
    bottom: -10px;
}

/* RESPONSIVE HP */
@media (max-width: 390px) {

    .header {
        padding-left: 14px;
        padding-right: 14px;
        grid-template-columns: 75px minmax(0, 1fr) 30px;
        column-gap: 6px;
    }

    .brand-logo {
        width: 80px;
        height: 80px;
        margin: 0;
    }

    .header h1 {
        font-size: 23px;
        transform: translateX(-8px);
    }

    .content {
        padding-left: 13px;
        padding-right: 13px;
    }

    .card-header h3 {
        font-size: 16px;
    }

    .status {
        font-size: 10px;
    }
}

/* RESPONSIVE DESKTOP */
@media (min-width: 600px) {

    body {
        padding: 20px 0;
    }

    .app-container {
        border-radius: 25px;
        overflow: hidden;
        min-height: calc(100vh - 40px);
    }

    .bottom-nav {
        bottom: 20px;
        border-radius: 0 0 25px 25px;
    }
}

</style>
</head>

<body>

<div class="app-container">

    <!-- HEADER -->
    <header class="header">

        <a href="profil.php" class="back-button">
            &#10094;
        </a>

        <img
            src="../../assets/logonew.png"
            alt="Logo Kindora"
            class="brand-logo"
        >

        <h1>Pengajuan Saya</h1>

        <button
            class="notification"
            type="button"
            onclick="alert('Belum ada notifikasi baru.')"
            aria-label="Notifikasi"
        >
            🔔
        </button>

    </header>

    <main class="content">

        <h2 class="page-title">Riwayat Pengajuan</h2>

        <p class="page-description">
            Pantau barang donasi yang sudah Anda ajukan beserta statusnya.
        </p>

        <div id="daftarPengajuan">
            <p>Memuat pengajuan...</p>
        </div>

    </main>

    <!-- BOTTOM NAVIGATION -->
    <nav class="bottom-nav">

        <a href="../menu beranda/beranda.php" class="nav-item">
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

        <a href="profil.php" class="nav-item active">
            <span class="nav-icon">♙</span>
            <span>Profil</span>
        </a>

    </nav>

</div>

<script>

const API_BASE = "https://kindora-tau.vercel.app/api";

function ambilToken() {
    return localStorage.getItem("kindora_token");
}

function escapeHtml(teks) {
    return String(teks ?? "")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
}

function pesanError(result) {
    if (result && result.errors) {
        return result.errors.map(e => e.message).join(" ");
    }
    return (result && result.message) || "Terjadi kesalahan. Coba lagi.";
}

function formatTanggal(tanggal) {
    if (!tanggal) return "-";
    const d = new Date(tanggal);
    if (isNaN(d)) return "-";
    return d.toLocaleDateString("id-ID", {
        day: "numeric", month: "long", year: "numeric"
    });
}

async function apiFetch(path, options = {}) {
    const token = ambilToken();
    const headers = Object.assign({}, options.headers || {});
    if (token) headers["Authorization"] = "Bearer " + token;
    const response = await fetch(API_BASE + path, Object.assign({}, options, { headers }));
    const result = await response.json().catch(() => ({}));
    return { response, result };
}

const LABEL_PENGAJUAN = {
    "menunggu": "Menunggu Persetujuan",
    "disetujui": "Disetujui",
    "ditolak": "Ditolak"
};

function alamatLengkap(item) {
    const bagian = [
        item.alamat_lengkap,
        item.rt_rw ? "RT/RW " + item.rt_rw : "",
        item.desa_kelurahan,
        item.kecamatan,
        item.kota_kabupaten
    ].filter(Boolean);
    return bagian.join(", ") || "-";
}

function kartuPengajuan(item) {
    const barang = item.donasi_barang || {};
    return `
        <article class="pengajuan-card">
            <div class="card-header">
                <h3>${escapeHtml(barang.nama_barang || "Barang Donasi")}</h3>
                <span class="status">${escapeHtml(LABEL_PENGAJUAN[item.status_pengajuan] || item.status_pengajuan || "-")}</span>
            </div>
            <div class="detail-row">
                <strong>Nama Penerima:</strong><br>
                ${escapeHtml(item.nama_penerima || "-")}
            </div>
            <div class="detail-row">
                <strong>Nomor Telepon:</strong><br>
                ${escapeHtml(item.nomor_hp || "-")}
            </div>
            <div class="detail-row">
                <strong>Alamat:</strong><br>
                ${escapeHtml(alamatLengkap(item))}
            </div>
            <div class="detail-row">
                <strong>Kode Pos:</strong><br>
                ${escapeHtml(item.kode_pos || "-")}
            </div>
            <div class="alasan">
                <strong>Alasan Pengajuan:</strong><br>
                ${escapeHtml(item.alasan || "-").replaceAll("\n", "<br>")}
            </div>
            <div class="tanggal">
                Diajukan: ${formatTanggal(item.tanggal_pengajuan)}
            </div>
        </article>
    `;
}

const KOTAK_KOSONG = `
    <div class="empty-box">
        <div class="empty-icon">📦</div>
        <h3>Belum Ada Pengajuan</h3>
        <p>
            Anda belum mengajukan barang donasi.
            Silakan kunjungi katalog untuk memilih barang
            yang ingin diajukan.
        </p>
    </div>
`;

async function muatPengajuanSaya() {
    const wadah = document.getElementById("daftarPengajuan");
    if (!ambilToken()) {
        wadah.innerHTML = "<p>Silakan login dulu untuk melihat halaman ini. <a href='../login/login.php'>Ke halaman login</a></p>";
        return;
    }
    try {
        const { response, result } = await apiFetch("/pengajuan/saya");
        if (!response.ok || !result.success) {
            wadah.innerHTML = `<p>${escapeHtml(pesanError(result))}</p>`;
            return;
        }
        const daftar = result.data || [];
        wadah.innerHTML = daftar.length ? daftar.map(kartuPengajuan).join("") : KOTAK_KOSONG;
    } catch (error) {
        wadah.innerHTML = "<p>Tidak bisa terhubung ke backend. Coba lagi nanti.</p>";
    }
}

muatPengajuanSaya();

</script>

</body>
</html>
