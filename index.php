<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/helpers.php';
$user = require_login();
$pageTitle = 'Ringkasan';
$stats = [
    'books' => (int) db()->query('SELECT COALESCE(SUM(stock),0) FROM books')->fetchColumn(),
    'titles' => (int) db()->query('SELECT COUNT(*) FROM books')->fetchColumn(),
    'active' => (int) db()
        ->query("SELECT COUNT(*) FROM loans WHERE status='borrowed'")
        ->fetchColumn(),
    'members' => (int) db()
        ->query("SELECT COUNT(*) FROM users WHERE role='anggota' AND active=1")
        ->fetchColumn(),
];
$recentQuery = <<<'SQL'
SELECT
    l.id,
    l.borrow_date,
    l.due_date,
    l.status,
    u.name AS member,
    b.title
FROM loans AS l
JOIN users AS u ON u.id = l.member_id
JOIN books AS b ON b.id = l.book_id
SQL;
if ($user['role'] === 'anggota') {
    $stmt = db()->prepare($recentQuery . ' WHERE l.member_id=? ORDER BY l.id DESC LIMIT 6');
    $stmt->execute([$user['id']]);
    $recent = $stmt->fetchAll();
} else {
    $recent = db()
        ->query($recentQuery . ' ORDER BY l.id DESC LIMIT 6')
        ->fetchAll();
}
require __DIR__ . '/includes/header.php';
?>
<section class="welcome">
    <div>
        <div class="eyebrow">SENIN, <?= strtoupper(date('d F Y')) ?></div>
        <h1>Halo, <?= e($user['name']) ?> <span class="wave">✦</span></h1>
        <p>Selamat datang kembali. Berikut ringkasan perpustakaan hari ini.</p>
    </div>
    <a class="button button-primary" href="catalog.php">Jelajahi katalog <span>↗</span></a>
</section>
<section class="stat-grid">
    <article class="stat-card">
        <div class="stat-icon purple">▤</div>
        <span>Total eksemplar</span>
        <strong><?= number_format($stats['books']) ?></strong>
        <small><?= $stats['titles'] ?> judul koleksi</small>
    </article>
    <article class="stat-card">
        <div class="stat-icon blue">⇄</div>
        <span>Sedang dipinjam</span>
        <strong><?= number_format($stats['active']) ?></strong>
        <small>transaksi aktif</small>
    </article>
    <article class="stat-card">
        <div class="stat-icon green">♙</div>
        <span>Anggota aktif</span>
        <strong><?= number_format($stats['members']) ?></strong>
        <small>terdaftar di sistem</small>
    </article>
    <article class="stat-card">
        <div class="stat-icon orange">⌕</div>
        <span>Denda harian</span>
        <strong><?= money(FINE_PER_DAY) ?></strong>
        <small>per buku terlambat</small>
    </article>
</section>
<section class="panel">
    <div class="panel-head">
        <div>
            <h2>Transaksi terbaru</h2>
            <p>Pantau aktivitas sirkulasi buku</p>
        </div>

        <?php if (in_array($user['role'], ['admin', 'petugas'], true)): ?>

        <a class="text-link" href="loans.php">Lihat semua →</a>

        <?php endif; ?>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>PEMINJAM</th>
                    <th>JUDUL BUKU</th>
                    <th>TANGGAL PINJAM</th>
                    <th>TENGGAT</th>
                    <th>STATUS</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent as $row): ?> <?php
                $late = $row['status'] === 'borrowed' && $row['due_date'] < date('Y-m-d');
                $badgeClass = $row['status'] === 'returned'
                    ? 'badge-green'
                    : ($late ? 'badge-red' : 'badge-blue');
                $statusLabel = $row['status'] === 'returned'
                    ? 'Dikembalikan'
                    : ($late ? 'Terlambat' : 'Dipinjam');
                ?>

                <tr>
                    <td><b><?= e($row['member']) ?></b></td>
                    <td><?= e($row['title']) ?></td>
                    <td><?= e($row['borrow_date']) ?></td>
                    <td><?= e($row['due_date']) ?></td>
                    <td>
                        <span class="badge <?= $badgeClass ?>"><?= $statusLabel ?></span>
                    </td>
                </tr>

                <?php endforeach; if (!$recent): ?>

                <tr>
                    <td colspan="5" class="empty">Belum ada transaksi sirkulasi.</td>
                </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
