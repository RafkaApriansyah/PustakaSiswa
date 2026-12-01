<?php
require_once __DIR__ . '/../config/config.php';
require_role(['admin', 'petugas']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../members.php');
}
verify_csrf();
$id = (int) ($_POST['id'] ?? 0);
$s = db()->prepare("SELECT COUNT(*) FROM loans WHERE member_id=? AND status='borrowed'");
$s->execute([$id]);
if ((int) $s->fetchColumn() > 0) {
    flash('Anggota masih memiliki pinjaman aktif.', 'error');
} else {
    $u = db()->prepare("UPDATE users SET active=0 WHERE id=? AND role='anggota'");
    $u->execute([$id]);
    flash('Anggota dinonaktifkan; riwayat transaksi tetap tersimpan.');
}
redirect('../members.php');
