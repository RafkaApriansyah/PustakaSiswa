<?php
require_once __DIR__ . '/config/config.php';
if (current_user()) {
    redirect('index.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = (string) ($_POST['password'] ?? '');
    $stmt = db()->prepare(
        'SELECT id,name,email,password,role,active FROM users WHERE email=? LIMIT 1',
    );
    $stmt->execute([$email ?: '']);
    $row = $stmt->fetch();
    if ($row && $row['active'] && password_verify($password, $row['password'])) {
        session_regenerate_id(true);
        unset($row['password']);
        $_SESSION['user'] = $row;
        redirect('index.php');
    }
    $error = 'Email atau kata sandi tidak sesuai.';
}
$pageTitle = 'Masuk';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
    <div class="auth-card">
        <a class="brand auth-brand" href="login.php"
            ><img class="brand-logo" src="assets/images/pustaka-siswa-logo.png" alt="Pustaka Siswa" /></a
        >
        <div class="eyebrow">SELAMAT DATANG KEMBALI</div>
        <h1>Masuk ke akunmu</h1>
        <p class="muted">Gunakan akun perpustakaan untuk melanjutkan.</p>

        <?php if ($error): ?>

        <div class="alert alert-error"><?= e($error) ?></div>

        <?php endif; ?>

        <form method="post" data-validate novalidate>
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" /><label
                >Email<input type="email" name="email" placeholder="nama@sekolah.sch.id" required /></label
            ><label
                >Kata sandi<input
                    type="password"
                    name="password"
                    placeholder="Masukkan kata sandi"
                    required /></label
            ><button class="button button-primary button-wide">Masuk <span>→</span></button>
        </form>
        <p class="auth-register-link">Belum punya akun? <a href="register.php">Daftar sebagai anggota</a></p>
    </div>
    <div class="auth-art">
        <div class="art-circle">✦</div>
        <div class="book-stack"><i></i><i></i><i></i></div>
        <h2>Setiap buku membuka<br />kemungkinan baru.</h2>
        <p>Temukan bacaan favoritmu di PustakaSiswa.</p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
