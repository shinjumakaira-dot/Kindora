<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ubah Informasi Akun - Kindora</title>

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
    padding-bottom: 30px;
    box-shadow: 0 0 25px rgba(0,0,0,.06);
}

/* HEADER */
.header {
    min-height: 120px;
    padding: 25px 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f8f8e8;
}

.back-button {
    text-decoration: none;
    font-size: 28px;
    color: #086443;
}

.brand-logo {
    width: 75px;
    height: 75px;
    object-fit: contain;
}

.header h1 {
    font-size: 25px;
    color: #086443;
    flex: 1;
}

/* CONTENT */
.content {
    padding: 20px 17px 30px;
}

.description {
    color: #668475;
    font-size: 14px;
    line-height: 1.6;
    margin: 8px 0 20px;
}

/* FORM CARD */
.form-card {
    background: white;
    border: 1px solid #cce5d1;
    border-radius: 17px;
    padding: 18px;
}

.profile-photo {
    text-align: center;
    margin-bottom: 25px;
}

.profile-photo img {
    width: 95px;
    height: 95px;
    object-fit: cover;
    border-radius: 50%;
    background: #e0f0e0;
}

.photo-label {
    display: block;
    margin-top: 8px;
    color: #08734d;
    font-size: 13px;
    cursor: pointer;
    font-weight: 600;
}

.form-group {
    margin-bottom: 17px;
}

.form-group label {
    display: block;
    margin-bottom: 7px;
    font-size: 14px;
    font-weight: 600;
    color: #31594b;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #cce0d0;
    border-radius: 10px;
    background: #fbfdf8;
    font-size: 14px;
    color: #123d30;
    outline: none;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #08734d;
}

.form-group textarea {
    min-height: 90px;
    resize: vertical;
}

.btn {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 10px;
    background: #08734d;
    color: white;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
}

.message {
    padding: 12px;
    border-radius: 9px;
    background: #e3f4e5;
    color: #08734d;
    margin-bottom: 15px;
    font-size: 14px;
}

.error {
    padding: 12px;
    border-radius: 9px;
    background: #ffe9e9;
    color: #b52e2e;
    margin-bottom: 15px;
    font-size: 14px;
}

@media(max-width:390px) {
    .header h1 {
        font-size: 21px;
    }

    .content {
        padding-left: 13px;
        padding-right: 13px;
    }
}
</style>
</head>

<body>

<div class="app-container">

    <header class="header">

        <a href="profil.php" class="back-button">
            ❮
        </a>

        <img src="../../assets/logonew.png"
             class="brand-logo"
             alt="Logo Kindora">

        <h1>Ubah Informasi Akun</h1>

    </header>

    <main class="content">

        <h2>Informasi Pribadi</h2>

        <p class="description">
            Perbarui informasi akun Kindora kamu
            agar data profil selalu sesuai.
        </p>

        <div id="pesanUbahInfo"></div>

        <form id="formUbahInfo">

            <section class="form-card">

                <div class="profile-photo">

                    <img src="../../../assets/profil-siti.png"
                         alt="Foto Profil"
                         onerror="this.style.display='none'">

                    <label class="photo-label">
                        📷 Ubah Foto Profil
                    </label>

                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" id="inputNama" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="inputEmail" required>
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="tel" name="nomor_hp" id="inputNomorHp" placeholder="Contoh: 081234567890">
                </div>

                <button type="submit" class="btn">
                    Simpan Perubahan
                </button>

            </section>

        </form>

    </main>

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

function tampilPesan(teks, berhasil) {
    const wadah = document.getElementById("pesanUbahInfo");
    wadah.className = berhasil ? "message" : "error";
    wadah.textContent = teks;
}

async function muatInfoAkun() {
    if (!ambilToken()) {
        tampilPesan("Silakan login dulu untuk mengubah informasi akun.", false);
        return;
    }
    try {
        const { response, result } = await apiFetch("/user");
        if (response.ok && result.success && result.data) {
            document.getElementById("inputNama").value = result.data.nama_lengkap || "";
            document.getElementById("inputEmail").value = result.data.email || "";
            document.getElementById("inputNomorHp").value = result.data.nomor_telepon || "";
        } else {
            tampilPesan(pesanError(result), false);
        }
    } catch (error) {
        tampilPesan("Tidak bisa terhubung ke backend. Coba lagi nanti.", false);
    }
}

document.getElementById("formUbahInfo").addEventListener("submit", async function (event) {
    event.preventDefault();

    if (!ambilToken()) {
        alert("Silakan login dulu untuk mengubah informasi akun.");
        window.location.href = "../login/login.php";
        return;
    }

    const nama = document.getElementById("inputNama").value.trim();
    const email = document.getElementById("inputEmail").value.trim();
    const tombol = this.querySelector(".btn");
    tombol.disabled = true;
    tombol.textContent = "Menyimpan...";

    try {
        const { response, result } = await apiFetch("/user", {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ nama_lengkap: nama, email: email, nomor_telepon: document.getElementById("inputNomorHp").value.trim() })
        });

        if (!response.ok || !result.success) {
            tampilPesan(pesanError(result), false);
        } else {
            tampilPesan("Informasi akun berhasil diperbarui!", true);
            try {
                const tersimpan = JSON.parse(localStorage.getItem("kindora_user") || "{}");
                tersimpan.nama_lengkap = nama;
                tersimpan.email = email;
                localStorage.setItem("kindora_user", JSON.stringify(tersimpan));
            } catch (error) { /* abaikan */ }
        }
    } catch (error) {
        tampilPesan("Tidak bisa terhubung ke backend. Coba lagi nanti.", false);
    }

    tombol.disabled = false;
    tombol.textContent = "Simpan Perubahan";
});

muatInfoAkun();

</script>

</body>
</html>
