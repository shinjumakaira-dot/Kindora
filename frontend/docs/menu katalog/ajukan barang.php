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
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
.peta-lokasi { height: 260px; border-radius: 16px; margin: 12px 0 8px; z-index: 0; }
.tombol-lokasi-saya { display: inline-block; margin: 0 0 16px; padding: 10px 16px; border: none; border-radius: 12px; background: #087b55; color: #fff; font-weight: 600; cursor: pointer; }
.petunjuk-peta { font-size: 13px; color: #5b6b5f; margin: 0 0 8px; }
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

        <div class="alert" id="pesanAlert" style="display:none;"></div>

        <!-- INFORMASI BARANG -->

        <div class="product-card">

            <div class="product-image">

                <img id="gambarBarang" alt="Foto Barang" style="display:none;">
                <div id="gambarFallback" style="height:100%; display:flex; align-items:center; justify-content:center; font-size:40px;">📦</div>

            </div>

            <div class="product-info">

                <h2 id="namaBarang">
                    Memuat...
                </h2>

                <p id="kategoriBarang">
                    Kategori: -
                </p>

                <p id="kondisiBarang">
                    Kondisi: -
                </p>

            </div>

            <span class="status" id="statusBarang">
                Memuat...
            </span>

        </div>

        <!-- FORM PENGAJUAN -->

        <form id="formPengajuan">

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
                    ></textarea>

                    <span class="char-count">
                        <span id="charCount">0</span>/500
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
                            id="namaPenerima"
                            maxlength="100"
                            placeholder="Masukkan nama lengkap"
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
                            id="nomorHp"
                            maxlength="20"
                            placeholder="Masukkan nomor HP aktif"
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
                            id="alamatLengkap"
                            maxlength="500"
                            placeholder="Masukkan alamat lengkap (nama jalan, nomor rumah)"
                            required
                        ></textarea>

                    </div>

                </div>


                <!-- RT/RW -->
            <p class="petunjuk-peta">Klik titik di peta atau geser pin untuk mengisi alamat otomatis. Teks alamat tetap bisa diubah manual.</p>
            <div id="petaLokasi" class="peta-lokasi"></div>
            <button type="button" id="tombolLokasiSaya" class="tombol-lokasi-saya">Pakai lokasi saya</button>


                <div class="input-box">

                    <div class="input-icon">
                        <span>🏠</span>
                    </div>

                    <div class="input-content">

                        <label>RT/RW</label>

                        <input
                            type="text"
                            id="rtRw"
                            maxlength="20"
                            placeholder="Contoh: 003/005"
                            required
                        >

                    </div>

                </div>

                <!-- DESA/KELURAHAN -->

                <div class="input-box" style="display:none">

                    <div class="input-icon">
                        <span>🏘️</span>
                    </div>

                    <div class="input-content">

                        <label>Desa/Kelurahan</label>

                        <input
                            type="text"
                            id="desaKelurahan"
                            maxlength="100"
                            placeholder="Masukkan desa atau kelurahan"
                            required
                        >

                    </div>

                </div>

                <!-- KECAMATAN -->

                <div class="input-box" style="display:none">

                    <div class="input-icon">
                        <span>🗺️</span>
                    </div>

                    <div class="input-content">

                        <label>Kecamatan</label>

                        <input
                            type="text"
                            id="kecamatan"
                            maxlength="100"
                            placeholder="Masukkan kecamatan"
                            required
                        >

                    </div>

                </div>

                <!-- KOTA/KABUPATEN -->

                <div class="input-box" style="display:none">

                    <div class="input-icon">
                        <span>🏙️</span>
                    </div>

                    <div class="input-content">

                        <label>Kota/Kabupaten</label>

                        <input
                            type="text"
                            id="kotaKabupaten"
                            maxlength="100"
                            placeholder="Masukkan kota atau kabupaten"
                            required
                        >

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
                            id="kodePos"
                            maxlength="5"
                            pattern="[0-9]{5}"
                            inputmode="numeric"
                            placeholder="Masukkan kode pos (5 angka)"
                            required
                        >

                    </div>

                </div>

            </section>

            <!-- TOMBOL KIRIM -->

            <button type="submit" class="submit-button" id="tombolKirim">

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

const idBarang = new URLSearchParams(location.search).get("id");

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

function tampilPesan(teks, berhasil) {
    const alertBox = document.getElementById("pesanAlert");
    alertBox.textContent = teks;
    alertBox.className = "alert " + (berhasil ? "success" : "error");
    alertBox.style.display = "block";
    alertBox.scrollIntoView({ behavior: "smooth", block: "center" });
}

function matikanForm() {
    const tombol = document.getElementById("tombolKirim");
    tombol.disabled = true;
    tombol.style.opacity = "0.6";
}

// Ringkasan barang yang diajukan, dari API detail barang
async function muatBarang() {
    if (!idBarang || !/^\d+$/.test(idBarang)) {
        tampilPesan("Barang tidak ditemukan. Silakan kembali ke katalog.", false);
        matikanForm();
        return;
    }

    try {
        const response = await fetch(API_BASE + "/donasi/" + idBarang);
        const hasil = await response.json();

        if (!hasil.success) {
            tampilPesan(hasil.message || "Barang tidak ditemukan.", false);
            matikanForm();
            return;
        }

        const barang = hasil.data;
        document.getElementById("namaBarang").textContent = barang.nama_barang;
        document.getElementById("kategoriBarang").textContent =
            "Kategori: " + (barang.nama_kategori || "-");
        document.getElementById("kondisiBarang").textContent =
            "Kondisi: " + (LABEL_KONDISI[barang.kondisi_barang] || barang.kondisi_barang || "-");
        document.getElementById("statusBarang").textContent =
            LABEL_STATUS[barang.status_donasi] || barang.status_donasi;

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

        if (barang.status_donasi !== "tersedia") {
            tampilPesan("Barang ini sudah tidak tersedia untuk diajukan.", false);
            matikanForm();
        }
    } catch (e) {
        tampilPesan("Gagal memuat data barang. Periksa koneksi lalu muat ulang halaman.", false);
        matikanForm();
    }
}

// Kirim pengajuan ke backend, butuh login
document.getElementById("formPengajuan").addEventListener("submit", async function (event) {
    event.preventDefault();

    const token = localStorage.getItem("kindora_token");
    if (!token) {
        tampilPesan("Silakan login terlebih dahulu untuk mengajukan barang.", false);
        setTimeout(function () {
            window.location.href = "../login/login.php";
        }, 1500);
        return;
    }

    const tombol = document.getElementById("tombolKirim");
    const teksTombol = tombol.innerHTML;
    tombol.disabled = true;
    tombol.style.opacity = "0.6";
    tombol.textContent = "Mengirim...";

    try {
        const response = await fetch(API_BASE + "/pengajuan", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Authorization": "Bearer " + token
            },
            body: JSON.stringify({
                id_donasi: Number(idBarang),
                alasan: alasan.value.trim(),
                nama_penerima: document.getElementById("namaPenerima").value.trim(),
                nomor_hp: document.getElementById("nomorHp").value.trim(),
                alamat_lengkap: document.getElementById("alamatLengkap").value.trim(),
                rt_rw: document.getElementById("rtRw").value.trim(),
                desa_kelurahan: document.getElementById("desaKelurahan").value.trim() || document.getElementById("alamatLengkap").value.trim(),
                kecamatan: document.getElementById("kecamatan").value.trim() || document.getElementById("alamatLengkap").value.trim(),
                kota_kabupaten: document.getElementById("kotaKabupaten").value.trim() || document.getElementById("alamatLengkap").value.trim(),
                kode_pos: document.getElementById("kodePos").value.trim()
            })
        });

        const hasil = await response.json();

        if (!response.ok) {
            const detail = hasil.errors
                ? hasil.errors.map(function (e) { return e.message; }).join(" ")
                : hasil.message;
            tampilPesan(detail || "Pengajuan gagal dikirim.", false);
            tombol.disabled = false;
            tombol.style.opacity = "";
            tombol.innerHTML = teksTombol;
            return;
        }

        tampilPesan("Pengajuan berhasil dikirim! Status pengajuan: Menunggu Respons.", true);
        this.reset();
        charCount.textContent = "0";
        setTimeout(function () {
            window.location.href = "katalog.php";
        }, 2000);
    } catch (e) {
        tampilPesan("Tidak bisa terhubung ke backend. Periksa koneksi lalu coba lagi.", false);
        tombol.disabled = false;
        tombol.style.opacity = "";
        tombol.innerHTML = teksTombol;
    }
});

muatBarang();

</script>


<script>
(function () {
    var peta = L.map("petaLokasi").setView([-7.8166, 112.0118], 12);
    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: "&copy; OpenStreetMap"
    }).addTo(peta);
    var pin = null;

    function isiDariTitik(lat, lng) {
        if (pin) { pin.setLatLng([lat, lng]); }
        else {
            pin = L.marker([lat, lng], { draggable: true }).addTo(peta);
            pin.on("dragend", function () {
                var titik = pin.getLatLng();
                ambilAlamat(titik.lat, titik.lng);
            });
        }
        ambilAlamat(lat, lng);
    }

    function ambilAlamat(lat, lng) {
        fetch("https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=" + lat + "&lon=" + lng + "&accept-language=id")
            .then(function (r) { return r.json(); })
            .then(function (data) { if (data && data.address) { isiAlamat(data.address, data.display_name); } })
            .catch(function () { /* alamat tetap bisa diisi manual */ });
    }

    peta.on("click", function (e) { isiDariTitik(e.latlng.lat, e.latlng.lng); });

    document.getElementById("tombolLokasiSaya").addEventListener("click", function () {
        if (!navigator.geolocation) { alert("Browser tidak mendukung lokasi."); return; }
        navigator.geolocation.getCurrentPosition(function (pos) {
            peta.setView([pos.coords.latitude, pos.coords.longitude], 16);
            isiDariTitik(pos.coords.latitude, pos.coords.longitude);
        }, function () {
            alert("Izin lokasi ditolak. Klik titik di peta saja.");
        });
    });

    function isiAlamat(a, namaLengkap) {
        var bagian = [[a.road, a.house_number].filter(Boolean).join(" "), a.village || a.suburb || a.neighbourhood, a.city || a.county || a.town, a.state].filter(Boolean);
        if (bagian.length) document.getElementById("alamatLengkap").value = bagian.join(", ");
        var desa = a.village || a.suburb || a.neighbourhood;
        if (desa) document.getElementById("desaKelurahan").value = desa;
        var kec = a.city_district || a.district || a.municipality;
        if (kec) document.getElementById("kecamatan").value = kec;
        var kota = a.city || a.county || a.town;
        if (kota) document.getElementById("kotaKabupaten").value = kota;
        if (a.postcode) document.getElementById("kodePos").value = a.postcode;
    }
})();
</script>
</body>
</html>
