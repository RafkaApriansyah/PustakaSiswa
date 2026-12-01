<?php
require_once __DIR__ . '/config/config.php';
$user = require_role(['admin', 'petugas']);
$pageTitle = 'Data Buku';
$q = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$limit = 10;
$where = '';
$params = [];
if ($q !== '') {
    $where = 'WHERE b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?';
    $like = "%$q%";
    $params = [$like, $like, $like];
}
$count = db()->prepare("SELECT COUNT(*) FROM books b $where");
$count->execute($params);
$total = (int) $count->fetchColumn();
$booksQuery = "SELECT
    b.*,
    c.name AS category
FROM books AS b
JOIN categories AS c ON c.id = b.category_id
$where
ORDER BY b.id DESC
LIMIT $limit OFFSET " . ($page - 1) * $limit;
$stmt = db()->prepare($booksQuery);
$stmt->execute($params);
$books = $stmt->fetchAll();
$categories = db()->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
$edit = null;
if (isset($_GET['edit'])) {
    $s = db()->prepare('SELECT * FROM books WHERE id=?');
    $s->execute([(int) $_GET['edit']]);
    $edit = $s->fetch() ?: null;
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <div>
        <div class="eyebrow">PENGELOLAAN KOLEKSI</div>
        <h1>Data Buku</h1>
        <p>Tambah dan kelola koleksi perpustakaan.</p>
    </div>
</section>
<section class="panel form-panel">
    <div class="panel-head">
        <div>
            <h2><?= $edit ? 'Ubah buku' : 'Tambah buku' ?></h2>
            <p>Informasi koleksi dan jumlah stok</p>
        </div>
    </div>
    <form class="form-grid" method="post" action="actions/save_book.php" data-validate novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" />
        <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>" />
        <label>
            Judul buku
            <input name="title" required value="<?= e($edit['title'] ?? '') ?>" />
        </label>
        <label>
            Penulis
            <input name="author" required value="<?= e($edit['author'] ?? '') ?>" />
        </label>
        <label>
            ISBN
            <input name="isbn" value="<?= e($edit['isbn'] ?? '') ?>" />
        </label>
        <label>
            Kategori / rak
            <select name="category_id" required>
                <option value="">Pilih kategori</option>

                <?php foreach ($categories as $c): ?>
                <?php
                $selected = (int) ($edit['category_id'] ?? 0) === $c['id']
                    ? 'selected'
                    : '';
                ?>
                <option value="<?= $c['id'] ?>" <?= $selected ?>>
                    <?= e($c['name']) ?>
                </option>

                <?php endforeach; ?>
            </select>
        </label>
        <label>Stok
            <input
                type="number"
                name="stock"
                min="0"
                required
                value="<?= (int) ($edit['stock'] ?? 0) ?>"
            />
        </label>
        <label>URL sampul (opsional)
            <input
                type="url"
                name="cover_url"
                value="<?= e($edit['cover_url'] ?? '') ?>"
            />
        </label>
        <div class="form-actions">
            <button class="button button-primary">Simpan buku</button>

            <?php if ($edit): ?>

            <a class="button button-secondary" href="books.php">Batal</a>

            <?php endif; ?>
        </div>
    </form>
</section>
<section class="panel table-panel">
    <div class="panel-head">
        <div>
            <h2>Koleksi buku</h2>
            <p><?= $total ?> judul tercatat</p>
        </div>
        <form class="search-box compact">
            <span>⌕</span><input name="q" value="<?= e($q) ?>" placeholder="Cari judul, penulis, ISBN" />
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>JUDUL</th>
                    <th>PENULIS</th>
                    <th>KATEGORI / RAK</th>
                    <th>ISBN</th>
                    <th>STOK</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $b): ?>

                <tr>
                    <td><b><?= e($b['title']) ?></b></td>
                    <td><?= e($b['author']) ?></td>
                    <td><?= e($b['category']) ?></td>
                    <td><?= e($b['isbn']) ?></td>
                    <td><?= (int) $b['stock'] ?></td>
                    <td class="actions">
                        <a href="?edit=<?= $b['id'] ?>">Ubah</a>
                        <form method="post" action="actions/delete_book.php" data-confirm="Hapus buku ini?">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" /><input
                                type="hidden"
                                name="id"
                                value="<?= $b['id'] ?>"
                            /><button class="link-danger">Hapus</button>
                        </form>
                    </td>
                </tr>

                <?php endforeach; if (!$books): ?>

                <tr>
                    <td colspan="6" class="empty">Data buku belum ada.</td>
                </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="pagination">
        Halaman <?= $page ?> dari <?= max(1, (int) ceil($total / $limit)) ?>
        <span>
            <?php if ($page > 1): ?>

            <a href="?q=<?= urlencode($q) ?>&page=<?= $page - 1 ?>">← Sebelumnya</a>

            <?php endif; ?> <?php if ($page * $limit < $total): ?>

            <a href="?q=<?= urlencode($q) ?>&page=<?= $page + 1 ?>">Berikutnya →</a>

            <?php endif; ?>
        </span>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
