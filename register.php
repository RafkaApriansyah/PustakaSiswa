<?php
require_once __DIR__ . '/config/config.php';

if (current_user()) {
    redirect('index.php');
}

$error = '';
$name = '';
$email = '';
$studentId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL) ?: '';
    $studentId = trim($_POST['student_id'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

    if ($name === '' || mb_strlen($name) > 120) {
        $error = 'Nama wajib diisi dan maksimal 120 karakter.';
    } elseif ($email === '' || mb_strlen($email) > 190) {
        $error = 'Masukkan alamat email yang valid.';
    } elseif ($studentId === '' || mb_strlen($studentId) > 30) {
        $error = 'NIS wajib diisi dan maksimal 30 karakter.';
    } elseif (strlen($password) < 8) {
        $error = 'Kata sandi minimal 8 karakter.';
    } elseif ($password !== $passwordConfirmation) {
        $error = 'Konfirmasi kata sandi tidak cocok.';
    } else {
        try {
            $stmt = db()->prepare(
                "INSERT INTO users (name, email, password, role, student_id) VALUES (?, ?, ?, 'anggota', ?)",
            );
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $studentId]);
            flash('Pendaftaran berhasil. Silakan masuk dengan akunmu.');
            redirect('login.php');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $error = 'Email atau NIS sudah terdaftar.';
            } else {
                throw $exception;
            }
        }
    }
}

$pageTitle = 'Daftar';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
    <div class="auth-card">
        <a class="brand auth-brand" href="login.php">
            <img class="brand-logo" src="assets/images/pustaka-siswa-logo.png" alt="Pustaka Siswa" />
        </a>
        <div class="eyebrow">BUAT AKUN ANGGOTA</div>
        <h1>Daftar akun</h1>
        <p class="muted">Isi data siswa untuk bergabung dengan perpustakaan.</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" data-validate novalidate>
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" />
            <label>Nama lengkap<input name="name" maxlength="120" value="<?= e($name) ?>" required /></label>
            <label>Email<input type="email" name="email" maxlength="190" value="<?= e($email) ?>" placeholder="nama@sekolah.sch.id" required /></label>
            <label>NIS<input name="student_id" maxlength="30" value="<?= e($studentId) ?>" required /></label>
            <label>Kata sandi<input type="password" name="password" minlength="8" autocomplete="new-password" required /></label>
            <label>Konfirmasi kata sandi<input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required /></label>
            <button class="button button-primary button-wide">Daftar <span>→</span></button>
        </form>
        <p class="auth-register-link">Sudah punya akun? <a href="login.php">Masuk</a></p>
    </div>
    <div class="auth-art">
        <div class="art-circle">✦</div>
        <div class="book-stack"><i></i><i></i><i></i></div>
        <h2>Setiap buku membuka<br />kemungkinan baru.</h2>
        <p>Temukan bacaan favoritmu di PustakaSiswa.</p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
