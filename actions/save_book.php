<?php
require_once __DIR__ . '/../config/config.php';
$user = require_role(['admin', 'petugas']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../books.php');
}
verify_csrf();
$id = (int) ($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$isbn = trim($_POST['isbn'] ?? '');
$category = (int) ($_POST['category_id'] ?? 0);
$stock = filter_var($_POST['stock'] ?? null, FILTER_VALIDATE_INT);
$cover = trim($_POST['cover_url'] ?? '');
if (!$title || !$author || !$category || $stock === false || $stock < 0) {
    flash('Lengkapi data buku dengan benar.', 'error');
    redirect('../books.php');
}
try {
    if ($id) {
        $s = db()->prepare(
            'UPDATE books SET title=?,author=?,isbn=?,category_id=?,stock=?,cover_url=? WHERE id=?',
        );
        $s->execute([$title, $author, $isbn ?: null, $category, $stock, $cover ?: null, $id]);
    } else {
        $s = db()->prepare(
            'INSERT INTO books(title,author,isbn,category_id,stock,cover_url) VALUES(?,?,?,?,?,?)',
        );
        $s->execute([$title, $author, $isbn ?: null, $category, $stock, $cover ?: null]);
    }
    flash('Data buku berhasil disimpan.');
} catch (PDOException $e) {
    flash(
        $e->getCode() === '23000' ? 'ISBN sudah digunakan.' : 'Data buku gagal disimpan.',
        'error',
    );
}
redirect('../books.php');
