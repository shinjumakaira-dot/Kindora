<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pesan - Kindora</title>

<style>

/* ======================================
   DASAR
====================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    background: #f3f8ee;
    color: #153e35;
    overflow-x: hidden;
}

.app-container {
    width: 100%;
    max-width: 490px;
    min-height: 100vh;
    margin: auto;
    background: #fbfbed;
    position: relative;
    padding-bottom: 110px;
    box-shadow: 0 0 20px rgba(0,0,0,0.05);
}

/* ======================================
   HEADER
====================================== */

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
    position: absolute;
    left: 50%;
    top: 65%;
    transform: translate(-50%, -50%);
    margin: 0;
    text-align: center;
    white-space: nowrap;
}

.notification {
    border: none;
    background: transparent;
    color: #086443;
    font-size: 29px;
    cursor: pointer;
    position: relative;
}

.notification::after {
    content: "";
    position: absolute;
    width: 11px;
    height: 11px;
    background: #e74d36;
    border-radius: 50%;
    top: 2px;
    right: 0;
}

/* ======================================
   SEARCH
====================================== */

.search-area {
    padding: 12px 18px 8px;
}

.search-box {
    height: 54px;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 0 18px;
    border: 1.5px solid #b5c9b2;
    border-radius: 35px;
    background: #fff;
}

.search-icon {
    font-size: 27px;
    color: #075c43;
}

.search-box input {
    border: none;
    outline: none;
    background: transparent;
    width: 100%;
    font-size: 17px;
    color: #153e35;
}

.search-box input::placeholder {
    color: #858585;
}

/* ======================================
   FILTER KATEGORI
====================================== */

.filter-wrapper {
    padding: 7px 17px 18px;
}

.filter-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 13px;
}

.filter-btn {
    height: 49px;
    border: none;
    border-radius: 30px;
    background: #e2eadb;
    color: #164b37;
    font-size: 15px;
    cursor: pointer;
    transition: .2s;
}

.filter-btn.active {
    background: linear-gradient(110deg, #086344, #087b55);
    color: white;
}

/* ======================================
   DAFTAR PERCAKAPAN
====================================== */

.chat-list {
    padding: 0 17px 10px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.chat-item {
    min-height: 94px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    border: 1.4px solid #d4dfcc;
    border-radius: 17px;
    background: transparent;
    text-decoration: none;
    color: inherit;
    transition: .2s;
}

.chat-item:first-child {
    background: #e7efdf;
    border-color: #d1dfca;
}

.chat-item:hover {
    background: #edf4e8;
}

/* ======================================
   AVATAR
====================================== */

.avatar-wrapper {
    width: 77px;
    height: 77px;
    flex-shrink: 0;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.avatar {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 43px;
    overflow: hidden;
    border: 2px solid #dce9d7;
}

.avatar-pink {
    background: #c9dfc5;
}

.avatar-blue {
    background: #c8dfc7;
}

.avatar-green {
    background: #c4ddc4;
}

.online-dot {
    position: absolute;
    width: 17px;
    height: 17px;
    border-radius: 50%;
    background: #07834c;
    border: 2px solid #fbfbed;
    bottom: 3px;
    right: 1px;
}

/* ======================================
   INFORMASI PERCAKAPAN
====================================== */

.chat-info {
    flex: 1;
    min-width: 0;
}

.chat-name {
    font-size: 17px;
    font-weight: 700;
    color: #172b27;
    margin-bottom: 9px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.chat-role {
    font-size: 14px;
    font-weight: 400;
    color: #253d36;
}

.chat-message {
    font-size: 14px;
    color: #50665c;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* ======================================
   WAKTU DAN PESAN BELUM DIBACA
====================================== */

.chat-right {
    min-width: 43px;
    height: 65px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}

.chat-time {
    font-size: 12px;
    color: #155d45;
    white-space: nowrap;
}

.unread {
    width: 23px;
    height: 23px;
    background: #086344;
    color: white;
    border-radius: 50%;
    font-size: 12px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chat-arrow {
    font-size: 30px;
    color: #075c43;
    font-weight: 300;
    flex-shrink: 0;
    line-height: 1;
}

/* ======================================
   PESAN KOSONG
====================================== */

.empty-message {
    display: none;
    text-align: center;
    padding: 35px 10px;
    color: #789084;
    font-size: 15px;
}

/* ======================================
   BOTTOM NAVIGATION
====================================== */

.bottom-nav {
    position: fixed;
    bottom: 0;
    border-radius: 0 0 25px 25px;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    max-width: 500px;
    height: 90px;
    background: linear-gradient(110deg, #086344, #087b55);
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    align-items: center;
    padding: 8px 5px 12px;
    z-index: 999;
}

.nav-item {
    text-decoration: none;
    color: #dceee4;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 5px;
    font-size: 14px;
    position: relative;
    border-radius: 0 0 25px 25px;
}

.nav-icon {
    font-size: 25px;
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

/* ======================================
   RESPONSIVE
====================================== */

@media (max-width: 390px) {

    .header {
        padding-left: 15px;
        padding-right: 15px;
    }

    .header h1 {
        font-size: 29px;
    }

    .brand-logo {
        width: 55px;
        height: 55px;
    }

    .chat-item {
        min-height: 84px;
        padding: 7px;
        gap: 8px;
    }

    .avatar-wrapper {
        width: 65px;
        height: 65px;
    }

    .avatar {
        width: 58px;
        height: 58px;
        font-size: 36px;
    }

    .chat-name {
        font-size: 14px;
        margin-bottom: 7px;
    }

    .chat-role {
        font-size: 12px;
    }

    .chat-message {
        font-size: 12px;
    }

    .chat-time {
        font-size: 10px;
    }

    .filter-btn {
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

        <img
            src="../../assets/logonew.png"
            alt="Logo Kindora"
            class="brand-logo"
        >

        <h1>Pesan</h1>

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
                placeholder="Cari percakapan..."
                oninput="filterChats()"
            >

        </div>

    </div>

    <!-- FILTER -->

    <div class="filter-wrapper">

        <div class="filter-list">

            <button
                type="button"
                class="filter-btn active"
                onclick="filterCategory(this, 'Semua')"
            >
                Semua
            </button>

            </div>

    </div>

    <!-- DAFTAR PERCAKAPAN -->

    <main class="chat-list" id="chatList">
        <p id="pesanStatus">Memuat percakapan...</p>
        <p class="empty-message" id="emptyMessage" style="display:none">
            Percakapan tidak ditemukan.
        </p>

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

        <a href="pesan.php" class="nav-item active">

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

function formatWaktu(tanggal) {
    if (!tanggal) return "";
    const d = new Date(tanggal);
    if (isNaN(d)) return "";
    const sekarang = new Date();
    const samaHari = d.toDateString() === sekarang.toDateString();
    if (samaHari) {
        return d.toLocaleTimeString("id-ID", { hour: "2-digit", minute: "2-digit" }).replace(".", ":");
    }
    const kemarin = new Date(sekarang);
    kemarin.setDate(sekarang.getDate() - 1);
    if (d.toDateString() === kemarin.toDateString()) return "Kemarin";
    return d.toLocaleDateString("id-ID", { day: "numeric", month: "short" });
}

const WARNA_AVATAR = ["avatar-pink", "avatar-blue", "avatar-green"];

function itemPercakapan(item, indeks) {
    const nama = (item.lawan && item.lawan.nama_lengkap) || "Pengguna Kindora";
    const terakhir = item.pesan_terakhir;
    const isi = terakhir ? terakhir.isi_pesan : "Belum ada pesan";
    const waktu = formatWaktu(terakhir ? terakhir.tanggal_kirim : item.tanggal_dibuat);
    return `
        <a href="percakapan.php?id=${item.id}&nama=${encodeURIComponent(nama)}"
           class="chat-item"
           data-name="${escapeHtml(nama.toLowerCase())}">
            <div class="avatar-wrapper">
                <div class="avatar ${WARNA_AVATAR[indeks % WARNA_AVATAR.length]}">👤</div>
            </div>
            <div class="chat-info">
                <h3 class="chat-name">${escapeHtml(nama)}</h3>
                <p class="chat-message">${escapeHtml(isi)}</p>
            </div>
            <div class="chat-right">
                <span class="chat-time">${escapeHtml(waktu)}</span>
            </div>
            <span class="chat-arrow">›</span>
        </a>
    `;
}

function filterCategory(button, category) {
    document.querySelectorAll(".filter-btn").forEach(btn => btn.classList.remove("active"));
    button.classList.add("active");
    filterChats();
}

function filterChats() {
    const keyword = document.getElementById("searchInput").value.toLowerCase().trim();
    const chats = document.querySelectorAll(".chat-item");
    let count = 0;
    chats.forEach(chat => {
        const cocok = chat.dataset.name.includes(keyword);
        chat.style.display = cocok ? "" : "none";
        if (cocok) count++;
    });
    document.getElementById("emptyMessage").style.display =
        (count === 0 && chats.length > 0) ? "block" : "none";
}

function showNotification() {
    alert("Belum ada notifikasi baru.");
}

async function muatPercakapan() {
    const status = document.getElementById("pesanStatus");
    if (!ambilToken()) {
        status.innerHTML = "Silakan login dulu untuk melihat halaman ini. <a href='../login/login.php'>Ke halaman login</a>";
        return;
    }
    try {
        const { response, result } = await apiFetch("/chat/percakapan");
        if (!response.ok || !result.success) {
            status.textContent = pesanError(result);
            return;
        }
        const daftar = result.data || [];
        if (!daftar.length) {
            status.textContent = "Belum ada percakapan.";
            return;
        }
        status.remove();
        document.getElementById("emptyMessage")
            .insertAdjacentHTML("beforebegin", daftar.map(itemPercakapan).join(""));
    } catch (error) {
        status.textContent = "Tidak bisa terhubung ke backend. Coba lagi nanti.";
    }
}

muatPercakapan();
</script>

</body>
</html>
