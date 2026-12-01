<?php
require_once __DIR__ . '/../config/config.php';
require_role(['admin', 'petugas']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../books.php');
}
verify_csrf();
try {
    $s = db()->prepare('DELETE FROM books WHERE id=?');
    $s->execute([(int) ($_POST['id'] ?? 0)]);
    flash('Buku berhasil dihapus.');
} catch (PDOException) {
    flash('Buku memiliki riwayat transaksi dan tidak dapat dihapus.', 'error');
}
redirect('../books.php');
