<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/helpers.php';
require_role(['admin', 'petugas']);
$pageTitle = 'Laporan';
$start = $_GET['start'] ?? date('Y-m-01');
$end = $_GET['end'] ?? date('Y-m-t');
if (
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start) ||
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end) ||
    $start > $end
) {
    $start = date('Y-m-01');
    $end = date('Y-m-t');
}
$reportQuery = <<<'SQL'
SELECT
    l.id,
    l.borrow_date,
    l.return_date,
    l.due_date,
    l.status,
    l.fine,
    u.name AS member_name,
    b.title
FROM loans AS l
JOIN users AS u ON u.id = l.member_id
JOIN books AS b ON b.id = l.book_id
WHERE l.borrow_date BETWEEN ? AND ?
ORDER BY l.borrow_date DESC, l.id DESC
SQL;
$s = db()->prepare($reportQuery);
$s->execute([$start, $end]);
$rows = $s->fetchAll();
$sum = array_reduce($rows, fn($n, $r) => $n + (int) $r['fine'], 0);
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <div>
        <div class="eyebrow">REKAPITULASI PERPUSTAKAAN</div>
        <h1>Laporan sirkulasi</h1>
        <p>Rekap transaksi dan denda pada rentang tanggal terpilih.</p>
    </div>
    <button class="button button-primary no-print" onclick="window.print()">Cetak laporan ↗</button>
</section>
<section class="panel form-panel no-print">
    <form class="inline-form" method="get">
        <label>Dari tanggal<input type="date" name="start" value="<?= e($start) ?>" /></label
        ><label>Sampai tanggal<input type="date" name="end" value="<?= e($end) ?>" /></label
        ><button class="button button-primary">Tampilkan</button>
    </form>
</section>
<section class="stat-grid report-stats">
    <article class="stat-card"><span>Total transaksi</span><strong><?= count($rows) ?></strong></article>
    <article class="stat-card"><span>Total denda tercatat</span><strong><?= money($sum) ?></strong></article>
</section>
<section class="panel table-panel">
    <div class="panel-head">
        <div>
            <h2>Periode <?= e($start) ?> — <?= e($end) ?></h2>
            <p>Dicetak pada <?= date('d-m-Y H:i') ?></p>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>ANGGOTA</th>
                    <th>BUKU</th>
                    <th>STATUS</th>
                    <th>DENDA</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>

                <tr>
                    <td><?= e($r['borrow_date']) ?></td>
                    <td><?= e($r['member_name']) ?></td>
                    <td><?= e($r['title']) ?></td>
                    <td><?= $r['status'] === 'returned' ? 'Dikembalikan' : 'Dipinjam' ?></td>
                    <td><?= money((int) $r['fine']) ?></td>
                </tr>

                <?php endforeach; if (!$rows): ?>

                <tr>
                    <td colspan="5" class="empty">Tidak ada transaksi dalam periode ini.</td>
                </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
