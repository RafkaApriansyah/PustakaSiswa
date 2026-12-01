<?php
require_once __DIR__ . '/../config/config.php';
require_role(['admin', 'petugas']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../categories.php');
}
verify_csrf();
try {
    $s = db()->prepare('DELETE FROM categories WHERE id=?');
    $s->execute([(int) ($_POST['id'] ?? 0)]);
    flash('Kategori berhasil dihapus.');
} catch (PDOException) {
    flash('Kategori masih digunakan oleh buku sehingga tidak dapat dihapus.', 'error');
}
redirect('../categories.php');
