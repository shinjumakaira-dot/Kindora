<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Donasi Saya - Kindora</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f7ec;
            color: #123d32;
        }

        /* CONTAINER UTAMA */
        .app-container {
            width: 100%;
            max-width: 515px;
            min-height: 100vh;
            margin: 0 auto;
            background: #fbfced;
            padding-bottom: 110px;
            border-radius: 28px;
            overflow: hidden;
        }

        /* HEADER */
        .header {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 50px 20px 25px;
            background: #fbfced;
        }

        .back-button {
            text-decoration: none;
            color: #086344;
            font-size: 30px;
            font-weight: bold;
            line-height: 1;
        }

        .header h1 {
            font-size: 23px;
            color: #086344;
            font-weight: bold;
        }

        /* KONTEN */
        .content {
            padding: 15px 18px 25px;
        }

        .intro {
            margin-bottom: 20px;
        }

        .intro h2 {
            color: #086344;
            font-size: 21px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        .intro p {
            color: #64766d;
            font-size: 13px;
        }

        /* DAFTAR RIWAYAT */
        .riwayat-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .riwayat-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            border: 1px solid #d7e5cd;
            border-radius: 17px;
            background: #fffef5;
        }

        .riwayat-card img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            flex-shrink: 0;
        }

        .riwayat-info {
            flex: 1;
            min-width: 0;
        }

        .riwayat-info h3 {
            font-size: 15px;
            color: #173e32;
            margin-bottom: 7px;
        }

        .riwayat-info p {
            font-size: 12px;
            color: #849087;
            margin-bottom: 9px;
        }

        /* STATUS DONASI */
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .selesai {
            color: #087348;
            background: #e4f3e9;
        }

        .proses {
            color: #b7791f;
            background: #fff1d1;
        }

        .menunggu {
            color: #3465a4;
            background: #e8f0fc;
        }

        /* FOOTER NAVIGASI */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 515px;
            height: 92px;
            background: linear-gradient(110deg, #08734d, #006044);
            display: flex;
            justify-content: space-around;
            align-items: center;
            border-radius: 0 0 28px 28px;
            z-index: 100;
            padding-bottom: 8px;
        }

        .nav-item {
            text-decoration: none;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
            font-size: 13px;
        }

        .nav-icon {
            font-size: 25px;
            line-height: 1;
        }

        .nav-item.active {
            color: #ffffff;
            font-weight: bold;
            text-decoration: underline;
            text-decoration-thickness: 2px;
            text-underline-offset: 8px;
        }

        /* TAMPILAN MOBILE */
        @media (max-width: 515px) {
            .app-container {
                border-radius: 0;
            }

            .bottom-nav {
                border-radius: 0;
            }
        }

        /* TAMPILAN DESKTOP */
        @media (min-width: 600px) {
            .app-container {
                margin-top: 20px;
                min-height: calc(100vh - 20px);
            }
        }
    </style>
</head>

<body>

<div class="app-container">

    <!-- HEADER -->
    <header class="header">
        <a href="donasi.php" class="back-button">‹</a>
        <h1>Riwayat Donasi</h1>
    </header>

    <!-- KONTEN RIWAYAT -->
    <main class="content">

        <div class="intro">
            <p>Daftar barang yang pernah kamu donasikan.</p>
        </div>

        <div class="riwayat-list" id="daftarRiwayat">
            <p>Memuat riwayat donasi...</p>
        </div>

        <div class="intro" style="margin-top:24px">
            <p><strong>Pengajuan Masuk</strong></p>
            <p>Pengajuan dari pengguna lain untuk barang donasimu.</p>
        </div>

        <div class="riwayat-list" id="daftarPengajuanMasuk">
            <p>Memuat pengajuan masuk...</p>
        </div>

    </main>

</div>

<!-- FOOTER NAVIGASI -->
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
    "tersedia": ["Tersedia", "menunggu", "◷"],
    "dalam_proses": ["Dalam Proses", "proses", "◷"],
    "sudah_didonasi": ["Selesai", "selesai", "✓"]
};

const LABEL_PENGAJUAN = {
    "menunggu": ["Menunggu Respons", "menunggu", "◷"],
    "disetujui": ["Disetujui", "selesai", "✓"],
    "ditolak": ["Ditolak", "menunggu", "✕"]
};

function kartuRiwayat(item) {
    const nama = escapeHtml(item.nama_barang);
    const [label, kelas, ikon] = LABEL_STATUS[item.status_donasi] || [item.status_donasi || "-", "menunggu", "◷"];
    const gambar = item.gambar_barang
        ? `<img src="${escapeHtml(item.gambar_barang)}" alt="${nama}" onerror="this.style.display='none'">`
        : "";
    return `
        <div class="riwayat-card">
            ${gambar}
            <div class="riwayat-info">
                <h3>${nama}</h3>
                <p>${formatTanggal(item.tanggal_dibuat)}</p>
                <span class="status ${kelas}">${ikon} ${escapeHtml(label)}</span>
            </div>
        </div>
    `;
}

function kartuPengajuanMasuk(item) {
    const barang = item.donasi_barang || {};
    const pemohon = item.profil_pengguna || {};
    const nama = escapeHtml(barang.nama_barang || "Barang Donasi");
    const [label, kelas, ikon] = LABEL_PENGAJUAN[item.status_pengajuan] || [item.status_pengajuan || "-", "menunggu", "◷"];
    const gambar = barang.gambar_barang
        ? `<img src="${escapeHtml(barang.gambar_barang)}" alt="${nama}" onerror="this.style.display='none'">`
        : "";
    const tombol = item.status_pengajuan === "menunggu" ? `
                <div style="margin-top:10px; display:flex; gap:8px">
                    <button type="button" onclick="responsPengajuan(${item.id}, 'terima', this)"
                        style="flex:1; padding:10px; border:none; border-radius:10px; background:#086344; color:#fff; font-weight:600; cursor:pointer">Terima</button>
                    <button type="button" onclick="responsPengajuan(${item.id}, 'tolak', this)"
                        style="flex:1; padding:10px; border:1px solid #c0392b; border-radius:10px; background:#fff; color:#c0392b; font-weight:600; cursor:pointer">Tolak</button>
                </div>` : "";
    return `
        <div class="riwayat-card">
            ${gambar}
            <div class="riwayat-info">
                <h3>${nama}</h3>
                <p>Diajukan oleh ${escapeHtml(pemohon.nama_lengkap || item.nama_penerima || "-")}</p>
                <p>${formatTanggal(item.tanggal_pengajuan)}</p>
                <span class="status ${kelas}">${ikon} ${escapeHtml(label)}</span>
                ${tombol}
            </div>
        </div>
    `;
}

async function responsPengajuan(id, aksi, tombol) {
    const yakin = confirm(aksi === "terima"
        ? "Terima pengajuan ini? Barang akan berstatus dalam proses."
        : "Tolak pengajuan ini?");
    if (!yakin) return;
    tombol.disabled = true;
    try {
        const { response, result } = await apiFetch(`/pengajuan/${id}/${aksi}`, { method: "PUT" });
        if (!response.ok || !result.success) {
            alert(pesanError(result));
            tombol.disabled = false;
            return;
        }
        alert(aksi === "terima" ? "Pengajuan diterima." : "Pengajuan ditolak.");
        muatSemua();
    } catch (error) {
        alert("Tidak bisa terhubung ke backend. Coba lagi nanti.");
        tombol.disabled = false;
    }
}

async function muatSemua() {
    const wadahRiwayat = document.getElementById("daftarRiwayat");
    const wadahMasuk = document.getElementById("daftarPengajuanMasuk");
    if (!ambilToken()) {
        const pesan = "<p>Silakan login dulu untuk melihat halaman ini. <a href='../login/login.php'>Ke halaman login</a></p>";
        wadahRiwayat.innerHTML = pesan;
        wadahMasuk.innerHTML = "";
        return;
    }
    try {
        const { response, result } = await apiFetch("/donasi/saya");
        if (!response.ok || !result.success) {
            wadahRiwayat.innerHTML = `<p>${escapeHtml(pesanError(result))}</p>`;
        } else {
            const daftar = result.data || [];
            wadahRiwayat.innerHTML = daftar.length
                ? daftar.map(kartuRiwayat).join("")
                : "<p>Belum ada riwayat donasi.</p>";
        }
    } catch (error) {
        wadahRiwayat.innerHTML = "<p>Tidak bisa terhubung ke backend. Coba lagi nanti.</p>";
    }
    try {
        const { response, result } = await apiFetch("/pengajuan/masuk");
        if (!response.ok || !result.success) {
            wadahMasuk.innerHTML = `<p>${escapeHtml(pesanError(result))}</p>`;
        } else {
            const daftar = result.data || [];
            wadahMasuk.innerHTML = daftar.length
                ? daftar.map(kartuPengajuanMasuk).join("")
                : "<p>Belum ada pengajuan masuk.</p>";
        }
    } catch (error) {
        wadahMasuk.innerHTML = "<p>Tidak bisa terhubung ke backend. Coba lagi nanti.</p>";
    }
}

muatSemua();

</script>

</body>
</html>
