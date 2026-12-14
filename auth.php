<?php
require_once __DIR__ . '/koneksi.php';

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$errors = [];
$success = '';
$mode = $_GET['mode'] ?? 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'register') {
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $email === '' || $password === '') {
            $errors[] = 'Semua kolom registrasi wajib diisi.';
        }
        if ($nama !== '' && mb_strlen($nama) > 50) {
            $errors[] = 'Nama maksimal 50 karakter.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Password minimal 6 karakter.';
        }

        if (!$errors) {
            $conn = koneksi();
            $cek = $conn->prepare('SELECT id FROM users WHERE nama = ? OR email = ? LIMIT 1');
            $cek->bind_param('ss', $nama, $email);
            $cek->execute();
            $sudahAda = $cek->get_result()->num_rows > 0;
            $cek->close();

            if ($sudahAda) {
                $errors[] = 'Nama atau email sudah terdaftar.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
                $stmt->bind_param('sss', $nama, $email, $hash);
                if ($stmt->execute()) {
                    $success = 'Registrasi berhasil. Silakan login menggunakan akun yang dibuat.';
                    $mode = 'login';
                } else {
                    $errors[] = 'Registrasi gagal. Silakan coba kembali.';
                }
                $stmt->close();
            }
        } else {
            $mode = 'register';
        }
    }

    if ($aksi === 'login') {
        $nama = trim($_POST['nama'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $password === '') {
            $errors[] = 'Nama dan password wajib diisi.';
        } else {
            $conn = koneksi();
            $stmt = $conn->prepare('SELECT id, nama, email, password FROM users WHERE nama = ? LIMIT 1');
            $stmt->bind_param('s', $nama);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['email'] = $user['email'];
                redirect('dashboard.php');
            } else {
                $errors[] = 'Nama atau password salah.';
            }
        }
        $mode = 'login';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk SIM-LAB</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-page">
<header class="site-header">
    <nav class="nav container">
        <a class="brand" href="auth.php"><img src="assets/logo-lab.svg" alt="Logo SIM-LAB" width="42" height="42"><span>SIM-LAB</span></a>
        <a class="nav-link" href="https://www.unila.ac.id" target="_blank" rel="noopener">Universitas Lampung</a>
    </nav>
</header>
<main class="auth-layout container">
    <section class="auth-intro">
        <span class="eyebrow">SISTEM INVENTARIS LABORATORIUM</span>
        <h1>Kelola peminjaman alat dengan lebih tertata.</h1>
        <p>SIM-LAB membantu asisten laboratorium mencatat, mencari, dan mengelola peminjaman inventaris praktikum.</p>
        <img class="auth-illustration" src="assets/logo-lab.svg" alt="Ilustrasi identitas laboratorium" width="170" height="170">
    </section>

    <section class="card auth-card">
        <div class="tabs">
            <a class="<?= $mode === 'login' ? 'tab active' : 'tab' ?>" href="auth.php?mode=login">Login</a>
            <a class="<?= $mode === 'register' ? 'tab active' : 'tab' ?>" href="auth.php?mode=register">Registrasi</a>
        </div>

        <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
        <?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>

        <?php if ($mode === 'register'): ?>
            <h2>Buat akun asisten</h2>
            <form method="POST" action="auth.php?mode=register">
                <fieldset>
                    <legend>Data Registrasi</legend>
                    <input type="hidden" name="aksi" value="register">
                    <label for="nama-reg">Nama pengguna</label>
                    <input id="nama-reg" type="text" name="nama" maxlength="50" placeholder="Nama asisten" required>
                    <label for="email-reg">Email</label>
                    <input id="email-reg" type="email" name="email" maxlength="100" placeholder="nama@email.com" required>
                    <label for="password-reg">Password</label>
                    <input id="password-reg" type="password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
                    <button class="btn primary full" type="submit">Daftar akun</button>
                </fieldset>
            </form>
        <?php else: ?>
            <h2>Selamat datang kembali</h2>
            <p class="muted">Masuk untuk membuka dashboard laboratorium.</p>
            <form method="POST" action="auth.php?mode=login">
                <fieldset>
                    <legend>Data Login</legend>
                    <input type="hidden" name="aksi" value="login">
                    <label for="nama-login">Nama pengguna</label>
                    <input id="nama-login" type="text" name="nama" maxlength="50" placeholder="Nama saat registrasi" required>
                    <label for="password-login">Password</label>
                    <input id="password-login" type="password" name="password" placeholder="Password akun" required>
                    <button class="btn primary full" type="submit">Masuk ke SIM-LAB</button>
                </fieldset>
            </form>
        <?php endif; ?>
    </section>
</main>
<footer class="site-footer"><p>&copy; <?= date('Y') ?> SIM-LAB • <?= e(NAMA_LAB) ?></p></footer>
<script src="assets/app.js" defer></script>
</body>
</html>
