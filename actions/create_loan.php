<?php
require_once __DIR__ . '/../config/config.php';
$user = require_role(['admin', 'petugas', 'anggota']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../loans.php');
}
verify_csrf();
$isMember = $user['role'] === 'anggota';
$member = $isMember ? (int) $user['id'] : (int) ($_POST['member_id'] ?? 0);
$book = (int) ($_POST['book_id'] ?? 0);
$today = new DateTimeImmutable('today');
$due = $today->modify('+' . LOAN_DAYS . ' days')->format('Y-m-d');
try {
    db()->beginTransaction();
    $m = db()->prepare(
        "SELECT id FROM users WHERE id=? AND role='anggota' AND active=1 FOR UPDATE",
    );
    $m->execute([$member]);
    if (!$m->fetch()) {
        throw new DomainException('Anggota tidak valid atau nonaktif.');
    }
    $b = db()->prepare('SELECT id,stock FROM books WHERE id=? FOR UPDATE');
    $b->execute([$book]);
    $bookRow = $b->fetch();
    if (!$bookRow || $bookRow['stock'] < 1) {
        throw new DomainException('Stok buku habis.');
    }
    $active = db()->prepare(
        "SELECT COUNT(*) FROM loans WHERE member_id = ? AND status = 'borrowed'",
    );
    $active->execute([$member]);
    if ((int) $active->fetchColumn() >= 3) {
        throw new DomainException('Anggota sudah mencapai batas 3 buku aktif.');
    }
    $insert = db()->prepare(
        "INSERT INTO loans (
            member_id,
            book_id,
            borrow_date,
            due_date,
            status,
            created_by
        ) VALUES (?, ?, ?, ?, 'borrowed', ?)",
    );
    $insert->execute([$member, $book, $today->format('Y-m-d'), $due, $user['id']]);
    $update = db()->prepare('UPDATE books SET stock=stock-1 WHERE id=?');
    $update->execute([$book]);
    db()->commit();
    flash('Peminjaman berhasil. Tenggat pengembalian ' . $due . '.');
} catch (DomainException $e) {
    if (db()->inTransaction()) {
        db()->rollBack();
    }
    flash($e->getMessage(), 'error');
} catch (Throwable $e) {
    if (db()->inTransaction()) {
        db()->rollBack();
    }
    flash('Peminjaman gagal diproses. Periksa data lalu coba lagi.', 'error');
}
redirect($isMember ? '../catalog.php' : '../loans.php');
