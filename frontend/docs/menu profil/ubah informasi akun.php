
<?php
session_start();

// DATA AWAL PROFIL
if (!isset($_SESSION['akun'])) {
    $_SESSION['akun'] = [
        'nama' => 'Siti Aisyah',
        'username' => 'siti_aisyah',
        'email' => 'sitiaisyah@gmail.com',
        'telepon' => '0812 3456 7890',
        'tanggal_lahir' => '',
        'alamat' => ''
    ];
}

$akun = $_SESSION['akun'];
$error = '';

// PROSES SIMPAN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $tanggal = $_POST['tanggal_lahir'] ?? '';
    $alamat = trim($_POST['alamat'] ?? '');

    if ($nama === '' || $email === '' || $telepon === '') {
        $error = 'Nama, email, dan nomor telepon wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {

        $_SESSION['akun'] = [
            'nama' => $nama,
            'username' => $username,
            'email' => $email,
            'telepon' => $telepon,
            'tanggal_lahir' => $tanggal,
            'alamat' => $alamat
        ];

        header("Location: ubah informasi akun.php?berhasil=1");
        exit;
    }
}

$akun = $_SESSION['akun'];
?>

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

        <?php if (isset($_GET['berhasil'])): ?>
            <div class="message">
                Informasi akun berhasil diperbarui!
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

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
                    <input type="text"
                           name="nama"
                           value="<?= htmlspecialchars($akun['nama']) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text"
                           name="username"
                           value="<?= htmlspecialchars($akun['username']) ?>">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           value="<?= htmlspecialchars($akun['email']) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="tel"
                           name="telepon"
                           value="<?= htmlspecialchars($akun['telepon']) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date"
                           name="tanggal_lahir"
                           value="<?= htmlspecialchars($akun['tanggal_lahir']) ?>">
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat"
                              placeholder="Masukkan alamat lengkap"><?= htmlspecialchars($akun['alamat']) ?></textarea>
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
