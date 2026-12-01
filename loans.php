<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/helpers.php';
require_role(['admin', 'petugas']);
$pageTitle = 'Sirkulasi';
$members = db()
    ->query("SELECT id,name,student_id FROM users WHERE role='anggota' AND active=1 ORDER BY name")
    ->fetchAll();
$books = db()->query('SELECT id,title,stock FROM books ORDER BY title')->fetchAll();
$loansQuery = <<<'SQL'
SELECT
    l.*,
    u.name AS member_name,
    u.student_id,
    b.title AS book_title
FROM loans AS l
JOIN users AS u ON u.id = l.member_id
JOIN books AS b ON b.id = l.book_id
ORDER BY (l.status = 'borrowed') DESC, l.id DESC
LIMIT 100
SQL;
$loans = db()->query($loansQuery)->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <div>
        <div class="eyebrow">PEMINJAMAN DAN PENGEMBALIAN</div>
        <h1>Sirkulasi buku</h1>
        <p>Maksimal 3 buku per anggota, durasi pinjam <?= LOAN_DAYS ?> hari.</p>
    </div>
</section>
<section class="panel form-panel">
    <div class="panel-head">
        <div>
            <h2>Catat peminjaman</h2>
            <p>Stok berkurang otomatis saat transaksi berhasil</p>
        </div>
    </div>
    <form method="post" action="actions/create_loan.php" class="inline-form" data-validate novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" /><label
            >Anggota<select name="member_id" required>
                <option value="">Pilih anggota</option>

                <?php foreach ($members as $m): ?>

                <option value="<?= $m['id'] ?>"><?= e($m['name'] . ' · ' . $m['student_id']) ?></option>

                <?php endforeach; ?>
            </select></label
        ><label
            >Buku<select name="book_id" required>
                <option value="">Pilih buku</option>

                <?php foreach ($books as $b): ?>
                <?php $disabled = $b['stock'] < 1 ? 'disabled' : ''; ?>
                <option value="<?= $b['id'] ?>" <?= $disabled ?>>
                    <?= e($b['title'] . ' · stok ' . $b['stock']) ?>
                </option>

                <?php endforeach; ?>
            </select></label
        ><button class="button button-primary">Proses pinjam</button>
    </form>
</section>
<section class="panel table-panel">
    <div class="panel-head">
        <div>
            <h2>Riwayat transaksi</h2>
            <p>Termasuk status keterlambatan dan kalkulasi denda</p>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ANGGOTA</th>
                    <th>BUKU</th>
                    <th>PINJAM</th>
                    <th>TENGGAT</th>
                    <th>KEMBALI</th>
                    <th>DENDA</th>
                    <th>STATUS / AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($loans as $l): ?> <?php
                $late = $l['status'] === 'borrowed' && $l['due_date'] < date('Y-m-d');
                $daysOverdue = max(
                    0,
                    (int) ((strtotime(date('Y-m-d')) - strtotime($l['due_date'])) / 86400),
                );
                $fine = $l['status'] === 'returned'
                    ? (int) $l['fine']
                    : $daysOverdue * FINE_PER_DAY;
                $badgeClass = $late ? 'badge-red' : 'badge-blue';
                $statusLabel = $late ? 'Terlambat' : 'Dipinjam';
                ?>

                <tr>
                    <td><b><?= e($l['member_name']) ?></b><br /><small><?= e($l['student_id']) ?></small></td>
                    <td><?= e($l['book_title']) ?></td>
                    <td><?= e($l['borrow_date']) ?></td>
                    <td><?= e($l['due_date']) ?></td>
                    <td><?= e($l['return_date'] ?? '—') ?></td>
                    <td><?= money($fine) ?></td>
                    <td>
                        <?php if ($l['status'] === 'borrowed'): ?>

                        <span class="badge <?= $badgeClass ?>"><?= $statusLabel ?></span>
                        <form
                            class="inline-action"
                            method="post"
                            action="actions/return_loan.php"
                            data-confirm="Catat buku ini dikembalikan hari ini?"
                        >
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" /><input
                                type="hidden"
                                name="loan_id"
                                value="<?= $l['id'] ?>"
                            /><button class="link-action">Kembalikan</button>
                        </form>

                        <?php else: ?>

                        <span class="badge badge-green">Dikembalikan</span>

                        <?php endif; ?>
                    </td>
                </tr>

                <?php endforeach; if (!$loans): ?>

                <tr>
                    <td colspan="7" class="empty">Belum ada transaksi.</td>
                </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
