<?php
require_once __DIR__ . '/../config/config.php';
require_role(['admin', 'petugas']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../categories.php');
}
verify_csrf();
$id = (int) ($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$shelf = trim($_POST['shelf_code'] ?? '');
if (!$name || !$shelf) {
    flash('Nama kategori dan kode rak wajib diisi.', 'error');
    redirect('../categories.php');
}
try {
    if ($id) {
        $s = db()->prepare('UPDATE categories SET name=?,shelf_code=? WHERE id=?');
        $s->execute([$name, $shelf, $id]);
    } else {
        $s = db()->prepare('INSERT INTO categories(name,shelf_code) VALUES(?,?)');
        $s->execute([$name, $shelf]);
    }
    flash('Kategori berhasil disimpan.');
} catch (PDOException) {
    flash('Kategori dengan nama tersebut sudah ada.', 'error');
}
redirect('../categories.php');
