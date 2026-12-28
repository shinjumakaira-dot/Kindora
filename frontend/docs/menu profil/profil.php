<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil - Kindora</title>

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
    padding-bottom: 110px;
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
    position: absolute;
    left: 50%;
    top: 65%;
    transform: translate(-50%, -50%);
    margin: 0;
    text-align: center;
    white-space: nowrap;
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

/* CONTENT */

.content {
    padding: 10px 17px 30px;
}

/* PROFILE CARD */

.profile-card {
    min-height: 142px;
    background: #e9f5e9;
    border: 1px solid #cce5d1;
    border-radius: 18px;
    padding: 14px;
    display: flex;
    align-items: center;
    gap: 17px;
    margin-bottom: 18px;
}

.profile-photo {
    width: 115px;
    height: 115px;
    border-radius: 50%;
    background: #d5ead8;
    flex-shrink: 0;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: visible;
}

.profile-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

.camera-button {
    position: absolute;
    width: 34px;
    height: 34px;
    right: -2px;
    bottom: 0;
    border-radius: 50%;
    background: #08734d;
    color: white;
    border: 3px solid #e9f5e9;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 17px;
    cursor: pointer;
}

.profile-info {
    flex: 1;
    min-width: 0;
}

.profile-info h2 {
    font-size: 24px;
    color: #123d30;
    margin-bottom: 8px;
    font-weight: 700;
}

.profile-info p {
    font-size: 18px;
    color: #45665e;
    margin-bottom: 6px;
    white-space: nowrap;
}

.profile-info .email {
    color: #398568;
}

/* MENU PROFILE */

.menu-list {
    padding: 0 14px;
    border-top: 1px solid #d3e5d5;
    border-radius: 15px;
}

.menu-item {
    min-height: 84px;
    display: flex;
    align-items: center;
    text-decoration: none;
    color: #142f2c;
    border-bottom: 1px solid #d3e5d5;
    gap: 22px;
    padding: 10px 0;
}

.menu-icon {
    width: 59px;
    height: 59px;
    border-radius: 50%;
    background: #e0f0e0;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #08734d;
    font-size: 32px;
    flex-shrink: 0;
}

.menu-text {
    flex: 1;
    font-size: 20px;
    font-weight: 500;
}

.menu-arrow {
    color: #27845c;
    font-size: 35px;
    font-weight: 300;
    padding-right: 4px;
}

/* BOTTOM NAVIGATION */

.bottom-nav {
    position: fixed;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    max-width: 500px;
    height: 90px;
    background: linear-gradient(110deg, #086344, #087b55);
    border-radius: 0 0 30px 30px;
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
    font-size: 25px;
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

/* RESPONSIVE */

@media (max-width: 390px) {
    .header {
        padding-left: 14px;
        padding-right: 14px;
    }

    .header h1 {
        font-size: 30px;
    }

    .brand-logo {
        width: 55px;
        height: 55px;
    }

    .content {
        padding-left: 13px;
        padding-right: 13px;
    }

    .profile-card {
        gap: 12px;
        padding: 11px;
    }

    .profile-photo {
        width: 95px;
        height: 95px;
    }

    .profile-info h2 {
        font-size: 20px;
    }

    .profile-info p {
        font-size: 14px;
    }

    .menu-item {
        min-height: 78px;
        gap: 17px;
    }

    .menu-icon {
        width: 52px;
        height: 52px;
        font-size: 28px;
    }

    .menu-text {
        font-size: 17px;
    }

    .nav-item {
        font-size: 13px;
    }

    .nav-icon {
        font-size: 26px;
    }
}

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
        bottom: 0;
        border-radius: 0 0 25px 25px;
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

        <h1>Profil</h1>

        <button
            class="notification"
            type="button"
            onclick="showNotification()"
            aria-label="Notifikasi"
        >
            🔔
        </button>

    </header>


    <main class="content">

        <!-- INFORMASI PROFIL -->
        <section class="profile-card">

            <div class="profile-photo">

                <img
                    src="../../../assets/profil-siti.png"
                    alt="Foto Profil"
                    onerror="this.style.display='none'; this.parentElement.insertAdjacentHTML('afterbegin', '<span style=&quot;font-size:65px&quot;>👩🏻</span>');"
                >

                <button
                    class="camera-button"
                    type="button"
                    onclick="document.getElementById('fotoProfil').click()"
                    aria-label="Ubah foto profil"
                >
                    📷
                </button>

                <input
                    type="file"
                    id="fotoProfil"
                    accept="image/*"
                    hidden
                    onchange="ubahFoto(event)"
                >

            </div>

            <div class="profile-info">

                <h2 id="namaProfil">Memuat...</h2>

                <p class="email" id="emailProfil"></p>

                <p class="email" id="teleponProfil"></p>

            </div>

        </section>


        <!-- MENU PROFIL -->
        <!-- MENU PROFIL -->
<section class="menu-list">

    <a href="ubah informasi akun.php" class="menu-item">
        <div class="menu-icon">👤</div>
        <span class="menu-text">Ubah Informasi Akun</span>
        <span class="menu-arrow">›</span>
    </a>

    <a href="ubah kata sandi.php" class="menu-item">
        <div class="menu-icon">🔒</div>
        <span class="menu-text">Ubah Kata Sandi</span>
        <span class="menu-arrow">›</span>
    </a>

    <a href="notifikasi.php" class="menu-item">
        <div class="menu-icon">🔔</div>
        <span class="menu-text">Notifikasi</span>
        <span class="menu-arrow">›</span>
    </a>

    <a href="bantuan.php" class="menu-item">
        <div class="menu-icon">❔</div>
        <span class="menu-text">Bantuan & FAQ</span>
        <span class="menu-arrow">›</span>
    </a>

    <a href="pengajuan saya.php" class="menu-item">
        <div class="menu-icon">📄</div>
        <span class="menu-text">Pengajuan Saya</span>
        <span class="menu-arrow">›</span>
    </a>

    <a href="#" id="tombolKeluar" class="menu-item">

        <div class="menu-icon">🚪</div>
        <span class="menu-text">Keluar</span>
        <span class="menu-arrow">›</span>

    </a>

    </main>


</div> <!-- Penutup app-container -->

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


<script>

// NOTIFIKASI
function showNotification() {
    alert("Belum ada notifikasi baru.");
}


// PREVIEW FOTO PROFIL
function ubahFoto(event) {

    const file = event.target.files[0];

    if (file) {

        const reader = new FileReader();

        reader.onload = function(e) {

            const foto = document.querySelector(".profile-photo img");

            if (foto) {
                foto.src = e.target.result;
                foto.style.display = "block";
            }

        };

        reader.readAsDataURL(file);

    }

}

</script>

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

async function muatProfil() {
    const namaEl = document.getElementById("namaProfil");
    const emailEl = document.getElementById("emailProfil");
    const teleponEl = document.getElementById("teleponProfil");

    // Tampilkan data tersimpan dulu supaya tidak kosong
    try {
        const tersimpan = JSON.parse(localStorage.getItem("kindora_user") || "null");
        if (tersimpan) {
            namaEl.textContent = tersimpan.nama_lengkap || "";
            emailEl.textContent = tersimpan.email || "";
        }
    } catch (error) { /* abaikan */ }

    if (!ambilToken()) {
        namaEl.textContent = "Belum login";
        emailEl.innerHTML = '<a href="../login/login.php">Ke halaman login</a>';
        return;
    }

    try {
        const { response, result } = await apiFetch("/user");
        if (response.ok && result.success && result.data) {
            namaEl.textContent = result.data.nama_lengkap || "";
            emailEl.textContent = result.data.email || "";
            teleponEl.textContent = result.data.nomor_telepon || "";
        }
    } catch (error) { /* tetap tampilkan data tersimpan */ }
}

document.getElementById("tombolKeluar").addEventListener("click", async function (event) {
    event.preventDefault();
    if (!confirm("Apakah Anda yakin ingin keluar?")) return;

    try {
        await apiFetch("/auth/logout", { method: "POST" });
    } catch (error) { /* tetap keluar di sisi frontend */ }

    localStorage.removeItem("kindora_token");
    localStorage.removeItem("kindora_user");
    localStorage.removeItem("kindora_login");
    window.location.href = "../login/login.php";
});

muatProfil();

</script>

</body>
</html>
