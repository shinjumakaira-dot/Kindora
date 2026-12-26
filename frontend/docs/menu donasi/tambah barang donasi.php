<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Barang Donasi - Kindora</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    background: #f3f8ef;
    color: #123f31;
}

.app-container {
    width: 100%;
    max-width: 490px;
    min-height: 100vh;
    margin: auto;
    background: #fbfcf2;
    position: relative;
    padding-bottom: 110px;
    box-shadow: 0 0 25px rgba(0, 70, 40, 0.08);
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

.header-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.back-button {
    text-decoration: none;
    color: #086b48;
    font-size: 35px;
    line-height: 1;
}

.logo {
    width: 110px;
    height: 110px;
    object-fit: contain;
    margin-top: -15px;
    margin-bottom: -15px;
    margin-left: -12px;
    flex-shrink: 0;
}

.header h1 {
    font-size: 25px;
    font-weight: 700;
    color: #08734f;
    position: absolute;
    left: 55%;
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
    font-size: 29px;
    color: #08734f;
    cursor: pointer;
}

.notification::after {
    content: "";
    position: absolute;
    width: 11px;
    height: 11px;
    background: #e65c3c;
    border-radius: 50%;
    right: 1px;
    top: 2px;
}

/* FORM CONTAINER */

.form-container {
    padding: 18px 20px 25px;
}

/* UPLOAD FOTO */

.upload-box {
    width: 100%;
    height: 180px;
    border: 1.5px dashed #9bcdb0;
    border-radius: 18px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    margin-bottom: 15px;
    background: rgba(247, 252, 242, 0.6);
    overflow: hidden;
    position: relative;
}

.upload-box:hover {
    background: #f0f8eb;
}

.upload-icon {
    font-size: 53px;
    color: #08734f;
    margin-bottom: 8px;
}

.upload-box strong {
    color: #075d42;
    font-size: 17px;
    margin-bottom: 7px;
}

.upload-box p {
    color: #8ca9a0;
    font-size: 13px;
    text-align: center;
    line-height: 1.5;
}

#previewImage {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: none;
    padding: 8px;
}

#removeImage {
    position: absolute;
    top: 8px;
    right: 8px;
    border: none;
    border-radius: 50%;
    background: #08734f;
    color: white;
    width: 30px;
    height: 30px;
    cursor: pointer;
    display: none;
}

/* INPUT GROUP */

.input-group {
    width: 100%;
    min-height: 73px;
    border: 1.3px solid #cce5d0;
    border-radius: 19px;
    display: flex;
    align-items: center;
    padding: 10px;
    margin-bottom: 14px;
    background: rgba(255,255,255,0.15);
    gap: 12px;
}

.input-icon {
    width: 53px;
    height: 53px;
    min-width: 53px;
    border-radius: 50%;
    background: #e0f0df;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #08734f;
    font-size: 28px;
}

.input-content {
    flex: 1;
    min-width: 0;
}

.input-content label {
    display: block;
    color: #203f37;
    font-size: 14px;
    font-weight: 650;
    margin-bottom: 7px;
}

.required {
    color: #e65b3e;
}

.input-content input,
.input-content select {
    width: 100%;
    border: none;
    outline: none;
    background: transparent;
    font-size: 14px;
    color: #31584b;
    padding: 2px 0;
}

.input-content input::placeholder,
.input-content textarea::placeholder {
    color: #8da9a3;
}

.input-content select {
    cursor: pointer;
    appearance: none;
}

.arrow {
    color: #08734f;
    font-size: 27px;
    padding-right: 3px;
}

/* DESKRIPSI */

.description-group {
    min-height: 173px;
    align-items: flex-start;
}

.description-group .input-icon {
    margin-top: 0;
}

.description-content {
    flex: 1;
    min-width: 0;
}

.description-content label {
    display: block;
    font-size: 14px;
    font-weight: 650;
    margin: 5px 0 9px;
}

.description-box {
    border: 1.3px solid #cce5d0;
    border-radius: 13px;
    padding: 10px;
    min-height: 120px;
    display: flex;
    flex-direction: column;
    background: transparent;
}

.description-box textarea {
    width: 100%;
    min-height: 75px;
    border: none;
    outline: none;
    resize: none;
    background: transparent;
    font-size: 14px;
    line-height: 1.5;
    color: #31584b;
}

.char-count {
    text-align: right;
    color: #77a997;
    font-size: 12px;
}

/* TOMBOL KIRIM */

.submit-button {
    width: 100%;
    height: 65px;
    margin-top: 13px;
    border: none;
    border-radius: 40px;
    background: linear-gradient(110deg, #086a48, #087b54);
    color: white;
    font-size: 20px;
    font-weight: 650;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    box-shadow: 0 4px 10px rgba(0, 100, 65, 0.08);
}

.submit-button:hover {
    background: #075c40;
}

.submit-button span {
    font-size: 23px;
}

/* BOTTOM NAVIGATION */

.bottom-nav {
    position: fixed;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    max-width: 490px;
    height: 90px;
    background: linear-gradient(110deg, #086344, #087b55);
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    align-items: center;
    padding: 8px 5px 12px;
    z-index: 100;
}

.nav-item {
    text-decoration: none;
    color: #e4f4e8;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 5px;
    font-size: 13px;
    position: relative;
}

.nav-icon {
    font-size: 27px;
    line-height: 1.1;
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
    bottom: -9px;
}

/* RESPONSIVE */

@media (min-width: 600px) {
    body {
        padding: 20px 0;
    }

    .app-container {
        border-radius: 25px;
        overflow: hidden;
    }

    .bottom-nav {
        bottom: 20px;
        border-radius: 0 0 25px 25px;
    }
}

@media (max-width: 360px) {
    .header h1 {
        font-size: 19px;
    }

    .form-container {
        padding-left: 14px;
        padding-right: 14px;
    }

    .input-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
    }

    .upload-box {
        height: 165px;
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

            <a href="javascript:history.back()" class="back-button">
                ‹
            </a>

            <img
                src="../../assets/logonew.png"
                alt="Logo Kindora"
                class="logo"
            >

            <h1>Tambah Barang Donasi</h1>

        </div>

        <button class="notification" onclick="showNotification()">
            ♧
        </button>

    </header>


    <!-- FORM TAMBAH DONASI -->
    <main class="form-container">

        <form id="donationForm">

            <!-- UPLOAD FOTO -->
            <label class="upload-box" for="photoInput">

                <div id="uploadContent">
                    <div class="upload-icon">📤</div>

                    <strong>Unggah Foto Barang</strong>

                    <p>
                        Klik untuk menambahkan foto atau<br>
                        pilih dari galeri
                    </p>
                </div>

                <img id="previewImage" alt="Preview foto barang">

                <button
                    type="button"
                    id="removeImage"
                    onclick="removePhoto(event)"
                >✕</button>

            </label>

            <input
                type="file"
                id="photoInput"
                accept="image/*"
                hidden
            >


            <!-- NAMA BARANG -->
            <div class="input-group">

                <div class="input-icon">📦</div>

                <div class="input-content">

                    <label>
                        Nama Barang <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="namaBarang"
                        placeholder="Contoh: Tas Ransel"
                        required
                    >

                </div>

            </div>


            <!-- KATEGORI -->
            <div class="input-group">

                <div class="input-icon">🏷️</div>

                <div class="input-content">

                    <label>
                        Kategori <span class="required">*</span>
                    </label>

                    <select id="kategori" required>
                        <option value="" disabled selected>
                            Memuat kategori...
                        </option>
                    </select>

                </div>

                <span class="arrow">›</span>

            </div>


            <!-- KONDISI -->
            <div class="input-group">

                <div class="input-icon">✓</div>

                <div class="input-content">

                    <label>
                        Kondisi <span class="required">*</span>
                    </label>

                    <select id="kondisi" required>
                        <option value="" disabled selected>
                            Pilih kondisi barang
                        </option>
                        <option value="baru">Baru</option>
                        <option value="baik">Baik</option>
                        <option value="layak_pakai">Layak Pakai</option>
                    </select>

                </div>

                <span class="arrow">›</span>

            </div>


            <!-- DESKRIPSI -->
            <div class="input-group description-group">

                <div class="input-icon">📝</div>

                <div class="description-content">

                    <label>
                        Deskripsi Barang <span class="required">*</span>
                    </label>

                    <div class="description-box">

                        <textarea
                            id="deskripsi"
                            maxlength="500"
                            placeholder="Tulis deskripsi lengkap mengenai barang yang akan didonasikan..."
                            required
                        ></textarea>

                        <div class="char-count">
                            <span id="charCount">0</span>/500
                        </div>

                    </div>

                </div>

            </div>


            <!-- LOKASI -->
            <div class="input-group">

                <div class="input-icon">📍</div>

                <div class="input-content">

                    <label>
                        Lokasi Donasi <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="lokasi"
                        placeholder="Contoh: Sukomoro, Nganjuk"
                        required
                    >

                </div>

                <span class="arrow">›</span>

            </div>


            <!-- TOMBOL KIRIM -->
            <p class="petunjuk-peta">Klik titik di peta atau geser pin untuk mengisi alamat otomatis. Teks alamat tetap bisa diubah manual.</p>
            <div id="petaLokasi" class="peta-lokasi"></div>
            <button type="button" id="tombolLokasiSaya" class="tombol-lokasi-saya">Pakai lokasi saya</button>

            <button type="submit" class="submit-button">
                <span>➤</span>
                Kirim Donasi
            </button>

        </form>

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

</div>


<script>

// UPLOAD FOTO DAN PREVIEW

const photoInput = document.getElementById("photoInput");
const previewImage = document.getElementById("previewImage");
const uploadContent = document.getElementById("uploadContent");
const removeImageButton = document.getElementById("removeImage");

photoInput.addEventListener("change", function() {

    const file = this.files[0];

    if (!file) return;

    if (!file.type.startsWith("image/")) {
        alert("Silakan pilih file gambar.");
        this.value = "";
        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        alert("Ukuran gambar maksimal 5 MB.");
        this.value = "";
        return;
    }

    const reader = new FileReader();

    reader.onload = function(event) {

        previewImage.src = event.target.result;

        previewImage.style.display = "block";
        uploadContent.style.display = "none";
        removeImageButton.style.display = "block";

    };

    reader.readAsDataURL(file);

});


// HAPUS FOTO

function removePhoto(event) {

    event.preventDefault();
    event.stopPropagation();

    photoInput.value = "";
    previewImage.src = "";

    previewImage.style.display = "none";
    uploadContent.style.display = "block";
    removeImageButton.style.display = "none";

}


// HITUNG KARAKTER DESKRIPSI

const description = document.getElementById("deskripsi");
const charCount = document.getElementById("charCount");

description.addEventListener("input", function() {

    charCount.textContent = this.value.length;

});


// NOTIFIKASI SEMENTARA

function showNotification() {

    alert("Belum ada notifikasi baru.");

}


// KIRIM DONASI KE API

const API_BASE = "https://kindora-tau.vercel.app/api";

async function muatKategori() {
    const select = document.getElementById("kategori");
    try {
        const response = await fetch(API_BASE + "/kategori");
        const result = await response.json();
        const daftar = result.data || [];
        select.innerHTML = '<option value="" disabled selected>Pilih kategori barang</option>' +
            daftar.map(k => `<option value="${k.id}">${k.nama_kategori}</option>`).join("");
    } catch (error) {
        select.innerHTML = '<option value="" disabled selected>Gagal memuat kategori</option>';
    }
}

muatKategori();

document.getElementById("donationForm").addEventListener("submit", async function(event) {

    event.preventDefault();

    const nama = document.getElementById("namaBarang").value.trim();
    const kategori = document.getElementById("kategori").value;
    const kondisi = document.getElementById("kondisi").value;
    const deskripsi = document.getElementById("deskripsi").value.trim();
    const lokasi = document.getElementById("lokasi").value.trim();

    if (!photoInput.files.length) {
        alert("Silakan unggah foto barang terlebih dahulu.");
        return;
    }

    if (!nama || !kategori || !kondisi || !deskripsi || !lokasi) {
        alert("Mohon lengkapi semua kolom yang wajib diisi.");
        return;
    }

    const token = localStorage.getItem("kindora_token");
    if (!token) {
        alert("Silakan login dulu untuk menambahkan donasi.");
        window.location.href = "../login/login.php";
        return;
    }

    const tombol = this.querySelector(".submit-button");
    tombol.disabled = true;
    const teksTombol = tombol.innerHTML;
    tombol.textContent = "Mengirim...";

    const formData = new FormData();
    formData.append("nama_barang", nama);
    formData.append("id_kategori", kategori);
    formData.append("kondisi_barang", kondisi);
    formData.append("deskripsi_barang", deskripsi);
    formData.append("lokasi_barang", lokasi);
    formData.append("gambar", photoInput.files[0]);

    try {
        const response = await fetch(API_BASE + "/donasi", {
            method: "POST",
            headers: { "Authorization": "Bearer " + token },
            body: formData
        });
        const result = await response.json().catch(() => ({}));

        if (!response.ok || !result.success) {
            const pesan = result.errors
                ? result.errors.map(e => e.message).join(" ")
                : (result.message || "Gagal menambahkan donasi.");
            alert(pesan);
            tombol.disabled = false;
            tombol.innerHTML = teksTombol;
            return;
        }

        alert("Donasi berhasil ditambahkan!");
        window.location.href = "donasi.php";
    } catch (error) {
        alert("Tidak bisa terhubung ke backend. Coba lagi nanti.");
        tombol.disabled = false;
        tombol.innerHTML = teksTombol;
    }

});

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
        var bagian = [a.road, a.village || a.suburb || a.town, a.city || a.county, a.state].filter(Boolean);
        document.getElementById("lokasi").value = bagian.length ? bagian.join(", ") : (namaLengkap || "");
    }
})();
</script>
</body>
</html>
```