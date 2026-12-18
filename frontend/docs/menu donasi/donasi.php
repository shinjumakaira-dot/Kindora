<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Donasi - Kindora</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f3f8ed;
            color: #123e31;
        }

        /* =========================
           CONTAINER UTAMA
        ========================= */

        .app-container {
            width: 100%;
            max-width: 500px;
            min-height: 100vh;
            margin: auto;
            background: #fbfced;
            position: relative;
            padding-bottom: 105px;
            box-shadow: 0 0 25px rgba(0, 60, 40, 0.08);
        }

        /* =========================
           HEADER
        ========================= */

        .header {
            height: 125px;
            padding: 55px 22px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            background: #fbfced;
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
            font-weight: 700;
            color: #086443;
            position: absolute;
            left: 50%;
            top: 65%;
            transform: translate(-50%, -50%);
            margin: 0;
            text-align: center;
            white-space: nowrap;
        }

        .notification {
            position: relative;
            border: none;
            background: transparent;
            color: #086344;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .notification-icon  {
            font-size: 25px;
            line-height: 1;
        }

        .notification::after {
            content: "";
            position: absolute;
            width: 10px;
            height: 10px;
            background: #e34d40;
            border-radius: 50%;
            top: -1px;
            right: -1px;
        }

        /* =========================
           KONTEN
        ========================= */

        .content {
            padding: 12px 18px 20px;
        }

        /* =========================
           BANNER DONASI
        ========================= */

        .hero {
            min-height: 165px;
            border-radius: 19px;
            background: #e1ebd5;
            display: flex;
            align-items: center;
            overflow: hidden;
            position: relative;
            margin-bottom: 20px;
        }

        .hero-content {
            width: 59%;
            padding: 17px 0 17px 19px;
            position: relative;
            z-index: 2;
        }

        .hero-content h2 {
            font-size: 23px;
            line-height: 1.13;
            color: #124c36;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .hero-content p {
            font-size: 14px;
            line-height: 1.4;
            color: #183d31;
        }

        .hero-image {
            position: absolute;
            width: 46%;
            height: 100%;
            right: 0;
            bottom: 0;
            object-fit: cover;
            object-position: center;
        }

        /* =========================
           KARTU MENU
        ========================= */

        .action-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 27px;
        }

        .action-card {
            min-height: 178px;
            border-radius: 18px;
            padding: 17px 15px;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            color: #123e31;
            position: relative;
            transition: 0.2s;
        }

        .action-card:active {
            transform: scale(0.97);
        }

        .action-card.add {
            background: linear-gradient(135deg, #086344, #07563b);
            color: white;
        }

        .action-card.history {
            background: #e2ead6;
        }

        .action-icon {
            width: 45px;
            height: 45px;
            margin-bottom: 9px;
        }

        .action-card h3 {
            font-size: 17px;
            line-height: 1.25;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .action-card p {
            font-size: 12px;
            line-height: 1.5;
        }

        .action-card.add p {
            color: #e2f0e7;
        }

        .action-card.history p {
            color: #244a3b;
        }

        .action-arrow {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 27px;
        }

        /* =========================
           JUDUL DAFTAR DONASI
        ========================= */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .section-heading h2 {
            font-size: 21px;
            color: #102e29;
            font-weight: 750;
        }

        .see-all {
            display: flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            color: #075b40;
            font-size: 14px;
            font-weight: 600;
        }

        /* =========================
           DAFTAR DONASI
        ========================= */

        .donation-list {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .donation-card {
            min-height: 133px;
            border: 1.3px solid #cbd8bd;
            border-radius: 17px;
            padding: 9px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fbfced;
            position: relative;
        }

        .donation-image {
            width: 122px;
            height: 113px;
            flex-shrink: 0;
            border-radius: 12px;
            object-fit: cover;
            background: #e9e9dc;
        }

        .donation-info {
            flex: 1;
            min-width: 0;
            padding-right: 2px;
        }

        .donation-title-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 5px;
            margin-bottom: 8px;
        }

        .donation-info h3 {
            color: #102e29;
            font-size: 14px;
            line-height: 1.25;
            font-weight: 700;
            flex: 1;
        }

        .status {
            background: #086344;
            color: white;
            font-size: 10px;
            padding: 4px 8px;
            border-radius: 20px;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .status svg {
            width: 13px;
            height: 13px;
        }

        .donation-detail {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #536d64;
            font-size: 12px;
            margin-bottom: 4px;
            line-height: 1.25;
        }

        .donation-detail svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            color: #087454;
        }

        .detail-arrow {
            position: absolute;
            right: 9px;
            top: 50%;
            transform: translateY(-50%);
            color: #075b40;
        }

        /* =========================
           NAVIGASI BAWAH
        ========================= */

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
            padding: 9px 7px 13px;
            z-index: 9999;
            border-radius: 0 0 30px 30px;
        }

        .nav-item {
            text-decoration: none;
            color: #e4f4e8;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            position: relative;
            height: 100%;
        }

        .nav-icon {
            width: 29px;
            height: 29px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            line-height: 1;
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
            bottom: 0;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (min-width: 600px) {
            body {
                padding: 20px 0;
                padding-bottom: 120px;
            }

            .app-container {
                border-radius: 28px;
                overflow: hidden;
            }

            .bottom-nav {
                bottom: 0;
                border-radius: 0 0 28px 28px;
            }
        }

        @media (max-width: 370px) {
            .content {
                padding-left: 13px;
                padding-right: 13px;
            }

            .hero-content h2 {
                font-size: 20px;
            }

            .hero-content p {
                font-size: 12px;
            }

            .donation-image {
                width: 100px;
                height: 105px;
            }

            .donation-info h3 {
                font-size: 12px;
            }

            .donation-detail {
                font-size: 10px;
            }

            .status {
                font-size: 9px;
                padding: 4px 6px;
            }

            .action-card {
                padding: 13px 11px;
            }

            .action-card h3 {
                font-size: 15px;
            }

            .action-card p {
                font-size: 11px;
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

        <h1>Donasi</h1>

        <button class="notification" onclick="showNotification()">
            <span class="notification-icon">🔔</span>
        </button>
    
    </header>


    <main class="content">

        <!-- BANNER -->
        <section class="hero">

            <div class="hero-content">

                <h2>
                    Berbagi<br>
                    Membawa Arti
                </h2>

                <p>
                    Jadilah donatur dan bantu mereka
                    yang membutuhkan dengan barang
                    yang kamu miliki.
                </p>

            </div>

            <img
                src="../../assets/banner-donasi.png"
                alt="Ilustrasi berbagi barang donasi"
                class="hero-image"
            >

        </section>


        <!-- MENU TAMBAH DAN RIWAYAT -->
        <section class="action-grid">

            <a href="tambah barang donasi.php" class="action-card add">

                <svg class="action-icon" viewBox="0 0 48 48"
                     fill="none" stroke="currentColor"
                     stroke-width="2.4" stroke-linejoin="round">
                    <path d="M5 13 24 4l19 9v23l-19 9L5 36V13Z"/>
                    <path d="m5 13 19 10 19-10"/>
                    <path d="M24 23v22"/>
                    <path d="m15 8 19 10"/>
                    <circle cx="39" cy="37" r="8" fill="#ffffff"/>
                    <path d="M39 32v10m-5-5h10"
                          stroke="#086344" stroke-width="2.5"/>
                </svg>

                <h3>Tambah<br>Barang Donasi</h3>

                <p>
                    Unggah barang donasi baru
                    yang ingin kamu bagikan.
                </p>

                <span class="action-arrow">›</span>

            </a>


            <a href="riwayat-donasi.php" class="action-card history">

                <svg class="action-icon" viewBox="0 0 48 48"
                     fill="none" stroke="#086344"
                     stroke-width="2.5" stroke-linecap="round"
                     stroke-linejoin="round">
                    <rect x="9" y="7" width="30" height="37" rx="3"/>
                    <path d="M18 7V4h12v3"/>
                    <path d="M17 17h14M17 25h14M17 33h14"/>
                    <path d="M5 14v27"/>
                </svg>

                <h3>Riwayat Donasi Saya</h3>

                <p>
                    Pantau barang yang sudah
                    kamu donasikan.
                </p>

            </a>

        </section>


        <!-- DAFTAR DONASI SAYA -->
        <section class="donation-section">

            <div class="section-heading">

                <h2>Daftar Donasi Saya</h2>

                <a href="riwayat-donasi.php" class="see-all">
                    Lihat Semua

                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2.2">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </a>

            </div>


            <div class="donation-list" id="daftarDonasi">
                <p>Memuat donasi saya...</p>
            </div>

        </section>

    </main>

</div> <!-- Penutup app-container -->


<!-- FOOTER -->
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


<script>
    // NOTIFIKASI SEMENTARA
    function showNotification() {
        alert("Belum ada notifikasi baru.");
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

const LABEL_STATUS = {
    "tersedia": "Tersedia",
    "dalam_proses": "Dalam Proses",
    "sudah_didonasi": "Sudah Didonasi"
};

function kartuDonasi(item) {
    const nama = escapeHtml(item.nama_barang);
    const gambar = item.gambar_barang
        ? `<img src="${escapeHtml(item.gambar_barang)}" alt="${nama}" class="donation-image" onerror="this.style.display='none'">`
        : "";
    return `
        <article class="donation-card">
            ${gambar}
            <div class="donation-info">
                <div class="donation-title-row">
                    <h3>${nama}</h3>
                    <span class="status">${escapeHtml(LABEL_STATUS[item.status_donasi] || item.status_donasi || "-")}</span>
                </div>
                <div class="donation-detail">
                    <span>Kategori: ${escapeHtml(item.nama_kategori || "-")}</span>
                </div>
                <div class="donation-detail">
                    <span>Donasi: ${formatTanggal(item.tanggal_dibuat)}</span>
                </div>
                <div class="donation-detail">
                    <span>Lokasi: ${escapeHtml(item.lokasi_barang || "-")}</span>
                </div>
            </div>
            <a href="../menu katalog/detail barang.php?id=${item.id}" aria-label="Lihat detail ${nama}">
                <svg class="detail-arrow" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="m9 18 6-6-6-6"/>
                </svg>
            </a>
        </article>
    `;
}

async function muatDonasiSaya() {
    const wadah = document.getElementById("daftarDonasi");
    if (!ambilToken()) {
        wadah.innerHTML = "<p>Silakan login dulu untuk melihat halaman ini. <a href='../login/login.php'>Ke halaman login</a></p>";
        return;
    }
    try {
        const { response, result } = await apiFetch("/donasi/saya");
        if (!response.ok || !result.success) {
            wadah.innerHTML = `<p>${escapeHtml(pesanError(result))}</p>`;
            return;
        }
        const daftar = result.data || [];
        wadah.innerHTML = daftar.length
            ? daftar.map(kartuDonasi).join("")
            : "<p>Belum ada donasi. Yuk tambah barang donasi pertamamu.</p>";
    } catch (error) {
        wadah.innerHTML = "<p>Tidak bisa terhubung ke backend. Coba lagi nanti.</p>";
    }
}

muatDonasiSaya();

</script>

</body>
</html>
