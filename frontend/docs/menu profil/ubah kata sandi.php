<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ubah Kata Sandi - Kindora</title>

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

.password-icon {
    text-align: center;
    margin-bottom: 25px;
}

.password-icon .icon {
    width: 85px;
    height: 85px;
    margin: auto;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    background: #e3f2e5;
    color: #08734d;
    font-size: 38px;
}

.password-icon p {
    margin-top: 10px;
    font-size: 13px;
    color: #668475;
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

.form-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #cce0d0;
    border-radius: 10px;
    background: #fbfdf8;
    font-size: 14px;
    color: #123d30;
    outline: none;
}

.form-group input:focus {
    border-color: #08734d;
}

.password-note {
    color: #668475;
    font-size: 12px;
    margin-top: 7px;
}

/* BUTTON */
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

.btn:hover {
    background: #065b3d;
}

/* MESSAGE */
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

        <h1>Ubah Kata Sandi</h1>

    </header>

    <main class="content">

        <h2>Keamanan Akun</h2>

        <p class="description">
            Perbarui kata sandi akun Kindora kamu
            untuk menjaga keamanan informasi akun.
        </p>

        <div id="pesanUbahSandi"></div>

        <form id="formUbahSandi">

            <section class="form-card">

                <div class="password-icon">
                    <div class="icon">🔒</div>
                    <p>Pastikan kata sandi baru mudah kamu ingat dan sulit ditebak.</p>
                </div>

                <div class="form-group">
                    <label>Kata Sandi Lama</label>
                    <input type="password"
                           name="sandi_lama"
                           placeholder="Masukkan kata sandi lama"
                           required>
                </div>

                <div class="form-group">
                    <label>Kata Sandi Baru</label>
                    <input type="password"
                           name="sandi_baru"
                           placeholder="Masukkan kata sandi baru"
                           minlength="8"
                           required>

                    <p class="password-note">
                        Gunakan minimal 8 karakter untuk kata sandi baru.
                    </p>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Kata Sandi Baru</label>
                    <input type="password"
                           name="konfirmasi_sandi"
                           placeholder="Masukkan ulang kata sandi baru"
                           minlength="8"
                           required>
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
    const wadah = document.getElementById("pesanUbahSandi");
    wadah.className = berhasil ? "message" : "error";
    wadah.textContent = teks;
}

document.getElementById("formUbahSandi").addEventListener("submit", async function (event) {
    event.preventDefault();

    if (!ambilToken()) {
        alert("Silakan login dulu untuk mengubah kata sandi.");
        window.location.href = "../login/login.php";
        return;
    }

    const lama = this.querySelector('[name="sandi_lama"]').value;
    const baru = this.querySelector('[name="sandi_baru"]').value;
    const konfirmasi = this.querySelector('[name="konfirmasi_sandi"]').value;

    if (baru.length < 8) {
        tampilPesan("Kata sandi baru minimal 8 karakter.", false);
        return;
    }
    if (baru !== konfirmasi) {
        tampilPesan("Konfirmasi kata sandi baru tidak sesuai.", false);
        return;
    }
    if (baru === lama) {
        tampilPesan("Kata sandi baru harus berbeda dari kata sandi lama.", false);
        return;
    }

    const tombol = this.querySelector(".btn");
    tombol.disabled = true;
    tombol.textContent = "Menyimpan...";

    try {
        const { response, result } = await apiFetch("/user/password", {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ password_lama: lama, password_baru: baru })
        });

        if (!response.ok || !result.success) {
            tampilPesan(pesanError(result), false);
        } else {
            tampilPesan("Kata sandi berhasil diperbarui!", true);
            this.reset();
        }
    } catch (error) {
        tampilPesan("Tidak bisa terhubung ke backend. Coba lagi nanti.", false);
    }

    tombol.disabled = false;
    tombol.textContent = "Simpan Perubahan";
});

</script>

</body>
</html>
