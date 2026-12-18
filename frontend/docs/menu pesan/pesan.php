
<?php
// ======================================
// DATA PERCAKAPAN KINDORA
// ======================================

$percakapan = [
    [
        "id" => 1,
        "nama" => "Siti Aisyah",
        "peran" => "Penerima",
        "pesan" => "Terima kasih banyak atas bantuannya!",
        "waktu" => "10:24",
        "belum_dibaca" => 1,
        "avatar" => "👩🏻",
        "warna" => "avatar-pink",
        "aktif" => true
    ],
    [
        "id" => 2,
        "nama" => "Budi Santoso",
        "peran" => "Donatur",
        "pesan" => "Baik, saya kirim sekarang ya.",
        "waktu" => "09:12",
        "belum_dibaca" => 2,
        "avatar" => "👨🏻",
        "warna" => "avatar-blue",
        "aktif" => true
    ],
    [
        "id" => 3,
        "nama" => "Rina Lestari",
        "peran" => "Penerima",
        "pesan" => "Barangnya sudah sampai, terima kasih...",
        "waktu" => "Kemarin",
        "belum_dibaca" => 0,
        "avatar" => "👩🏻",
        "warna" => "avatar-green",
        "aktif" => true
    ],
    [
        "id" => 4,
        "nama" => "Andi Pratama",
        "peran" => "Donatur",
        "pesan" => "Oke, nanti saya cek kembali.",
        "waktu" => "Kemarin",
        "belum_dibaca" => 0,
        "avatar" => "👨🏻",
        "warna" => "avatar-blue",
        "aktif" => true
    ],
    [
        "id" => 5,
        "nama" => "Dewi Anggraini",
        "peran" => "Penerima",
        "pesan" => "Terima kasih atas donasinya 🙏",
        "waktu" => "15 Mei",
        "belum_dibaca" => 0,
        "avatar" => "👩🏻",
        "warna" => "avatar-pink",
        "aktif" => true
    ],
    [
        "id" => 6,
        "nama" => "Rudi Hermawan",
        "peran" => "Donatur",
        "pesan" => "Baik, sama-sama.",
        "waktu" => "14 Mei",
        "belum_dibaca" => 0,
        "avatar" => "👨🏻",
        "warna" => "avatar-blue",
        "aktif" => true
    ],
    [
        "id" => 7,
        "nama" => "Nina Sari",
        "peran" => "Penerima",
        "pesan" => "Barangnya sudah saya terima dengan baik.",
        "waktu" => "12 Mei",
        "belum_dibaca" => 0,
        "avatar" => "👩🏻",
        "warna" => "avatar-green",
        "aktif" => true
    ]
];
?>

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

            <button
                type="button"
                class="filter-btn"
                onclick="filterCategory(this, 'Donatur')"
            >
                Donatur
            </button>

            <button
                type="button"
                class="filter-btn"
                onclick="filterCategory(this, 'Penerima')"
            >
                Penerima
            </button>

        </div>

    </div>

    <!-- DAFTAR PERCAKAPAN -->

    <main class="chat-list" id="chatList">

        <?php foreach ($percakapan as $item): ?>

            <a
                href="chat.php?id=<?= $item['id'] ?>"
                class="chat-item"
                data-name="<?= htmlspecialchars(strtolower($item['nama'])) ?>"
                data-role="<?= htmlspecialchars($item['peran']) ?>"
            >

                <!-- AVATAR -->

                <div class="avatar-wrapper">

                    <div class="avatar <?= $item['warna'] ?>">
                        <?= $item['avatar'] ?>
                    </div>

                    <span class="online-dot"></span>

                </div>

                <!-- INFORMASI CHAT -->

                <div class="chat-info">

                    <h3 class="chat-name">

                        <?= htmlspecialchars($item['nama']) ?>

                        <span class="chat-role">
                            (<?= htmlspecialchars($item['peran']) ?>)
                        </span>

                    </h3>

                    <p class="chat-message">
                        <?= htmlspecialchars($item['pesan']) ?>
                    </p>

                </div>

                <!-- WAKTU DAN JUMLAH PESAN -->

                <div class="chat-right">

                    <span class="chat-time">
                        <?= htmlspecialchars($item['waktu']) ?>
                    </span>

                    <?php if ($item['belum_dibaca'] > 0): ?>

                        <span class="unread">
                            <?= $item['belum_dibaca'] ?>
                        </span>

                    <?php endif; ?>

                </div>

                <!-- PANAH -->

                <span class="chat-arrow">›</span>

            </a>

        <?php endforeach; ?>

        <p class="empty-message" id="emptyMessage">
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

// ======================================
// FILTER KATEGORI
// ======================================

let selectedCategory = "Semua";

function filterCategory(button, category) {

    selectedCategory = category;

    document.querySelectorAll(".filter-btn").forEach(btn => {
        btn.classList.remove("active");
    });

    button.classList.add("active");

    filterChats();
}

// ======================================
// PENCARIAN PERCAKAPAN
// ======================================

function filterChats() {

    const keyword = document
        .getElementById("searchInput")
        .value.toLowerCase()
        .trim();

    const chats = document.querySelectorAll(".chat-item");

    let count = 0;

    chats.forEach(chat => {

        const name = chat.dataset.name;
        const role = chat.dataset.role.toLowerCase();

        const matchName = name.includes(keyword);

        const matchCategory =
            selectedCategory === "Semua" ||
            role === selectedCategory.toLowerCase();

        const visible = matchName && matchCategory;

        chat.style.display = visible ? "flex" : "none";

        if (visible) {
            count++;
        }

    });

    document.getElementById("emptyMessage").style.display =
        count === 0 ? "block" : "none";
}

// ======================================
// NOTIFIKASI
// ======================================

function showNotification() {
    alert("Belum ada notifikasi baru.");
}

</script>

</body>
</html>
