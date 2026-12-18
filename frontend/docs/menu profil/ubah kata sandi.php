
<?php
session_start();

// DATA AWAL KATA SANDI
if (!isset($_SESSION['kata_sandi'])) {
    $_SESSION['kata_sandi'] = 'kindora123';
}

$error = '';
$berhasil = '';

// PROSES UBAH KATA SANDI
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sandi_lama = $_POST['sandi_lama'] ?? '';
    $sandi_baru = $_POST['sandi_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi_sandi'] ?? '';

    if ($sandi_lama !== $_SESSION['kata_sandi']) {
        $error = 'Kata sandi lama yang kamu masukkan salah.';
    } elseif (strlen($sandi_baru) < 8) {
        $error = 'Kata sandi baru minimal 8 karakter.';
    } elseif ($sandi_baru !== $konfirmasi) {
        $error = 'Konfirmasi kata sandi baru tidak sesuai.';
    } elseif ($sandi_baru === $sandi_lama) {
        $error = 'Kata sandi baru harus berbeda dari kata sandi lama.';
    } else {
        $_SESSION['kata_sandi'] = $sandi_baru;
        header("Location: ubah kata sandi.php?berhasil=1");
        exit;
    }
}
?>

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

        <?php if (isset($_GET['berhasil'])): ?>
            <div class="message">
                Kata sandi berhasil diperbarui!
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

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

</body>
</html>
