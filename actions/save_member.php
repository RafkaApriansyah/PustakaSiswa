<?php
require_once __DIR__ . '/../config/config.php';
require_role(['admin', 'petugas']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../members.php');
}
verify_csrf();
$id = (int) ($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$student = trim($_POST['student_id'] ?? '');
$password = (string) ($_POST['password'] ?? '');
if (!$name || !$email || !$student || (!$id && strlen($password) < 8)) {
    flash('Lengkapi nama, email valid, NIS, dan kata sandi minimal 8 karakter.', 'error');
    redirect('../members.php');
}
try {
    if ($id) {
        if ($password !== '') {
            $s = db()->prepare(
                "UPDATE users SET name=?,email=?,student_id=?,password=? WHERE id=? AND role='anggota'",
            );
            $s->execute([$name, $email, $student, password_hash($password, PASSWORD_DEFAULT), $id]);
        } else {
            $s = db()->prepare(
                "UPDATE users SET name=?,email=?,student_id=? WHERE id=? AND role='anggota'",
            );
            $s->execute([$name, $email, $student, $id]);
        }
        flash('Data anggota berhasil diperbarui.');
    } else {
        $s = db()->prepare(
            "INSERT INTO users(name,email,password,role,student_id) VALUES(?,?,?,'anggota',?)",
        );
        $s->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $student]);
        flash('Anggota berhasil didaftarkan.');
    }
} catch (PDOException) {
    flash('Email atau NIS sudah terdaftar.', 'error');
}
redirect('../members.php');
