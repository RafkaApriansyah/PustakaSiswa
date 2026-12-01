<?php
require_once __DIR__ . '/../config/config.php';
$user = require_role(['admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../users.php');
}
verify_csrf();
$id = (int) ($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$role = $_POST['role'] ?? '';
$password = (string) ($_POST['password'] ?? '');
if (!$name || !$email || !in_array($role, ['admin', 'petugas', 'anggota'], true)) {
    flash('Lengkapi data pengguna.', 'error');
    redirect('../users.php');
}
try {
    if ($id) {
        if ($password !== '') {
            $s = db()->prepare('UPDATE users SET name=?,email=?,role=?,password=? WHERE id=?');
            $s->execute([$name, $email, $role, password_hash($password, PASSWORD_DEFAULT), $id]);
        } else {
            $s = db()->prepare('UPDATE users SET name=?,email=?,role=? WHERE id=?');
            $s->execute([$name, $email, $role, $id]);
        }
    } else {
        if (strlen($password) < 8) {
            throw new DomainException('Kata sandi minimal 8 karakter.');
        }
        $s = db()->prepare('INSERT INTO users(name,email,role,password) VALUES(?,?,?,?)');
        $s->execute([$name, $email, $role, password_hash($password, PASSWORD_DEFAULT)]);
    }
    flash('Pengguna tersimpan.');
} catch (DomainException $e) {
    flash($e->getMessage(), 'error');
} catch (PDOException) {
    flash('Email sudah digunakan atau data tidak valid.', 'error');
}
redirect('../users.php');
