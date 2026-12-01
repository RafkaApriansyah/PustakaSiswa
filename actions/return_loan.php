<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/helpers.php';
$user = require_role(['admin', 'petugas']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../loans.php');
}
verify_csrf();
$id = (int) ($_POST['loan_id'] ?? 0);
try {
    db()->beginTransaction();
    $s = db()->prepare(
        "SELECT id,book_id,due_date FROM loans WHERE id=? AND status='borrowed' FOR UPDATE",
    );
    $s->execute([$id]);
    $loan = $s->fetch();
    if (!$loan) {
        throw new DomainException('Peminjaman sudah ditutup atau tidak ditemukan.');
    }
    $returned = date('Y-m-d');
    $days = overdue_days($loan['due_date'], $returned);
    $fine = $days * FINE_PER_DAY;
    $u = db()->prepare("UPDATE loans SET status='returned',return_date=?,fine=? WHERE id=?");
    $u->execute([$returned, $fine, $id]);
    $b = db()->prepare('UPDATE books SET stock=stock+1 WHERE id=?');
    $b->execute([$loan['book_id']]);
    db()->commit();
    flash('Buku dikembalikan. Denda: ' . money($fine) . '.');
} catch (DomainException $e) {
    if (db()->inTransaction()) {
        db()->rollBack();
    }
    flash($e->getMessage(), 'error');
} catch (Throwable) {
    if (db()->inTransaction()) {
        db()->rollBack();
    }
    flash('Pengembalian gagal diproses.', 'error');
}
redirect('../loans.php');
