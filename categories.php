<?php
require_once __DIR__ . '/config/config.php';
require_role(['admin', 'petugas']);
$pageTitle = 'Kategori & Rak';
$edit = null;
if (isset($_GET['edit'])) {
    $s = db()->prepare('SELECT * FROM categories WHERE id=?');
    $s->execute([(int) $_GET['edit']]);
    $edit = $s->fetch() ?: null;
}
$categoriesQuery = <<<'SQL'
SELECT
    c.*,
    COUNT(b.id) AS book_count
FROM categories AS c
LEFT JOIN books AS b ON b.category_id = c.id
GROUP BY c.id
ORDER BY c.name
SQL;
$rows = db()->query($categoriesQuery)->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <div>
        <div class="eyebrow">PENGELOLAAN KOLEKSI</div>
        <h1>Kategori & Rak</h1>
        <p>Atur klasifikasi buku dan lokasi penyimpanan.</p>
    </div>
</section>
<section class="panel form-panel">
    <div class="panel-head">
        <div>
            <h2><?= $edit ? 'Ubah kategori' : 'Tambah kategori' ?></h2>
            <p>Kode rak membantu menemukan buku secara fisik</p>
        </div>
    </div>
    <form method="post" class="inline-form" action="actions/save_category.php" data-validate novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" />
        <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>" />
        <label>
            Nama kategori
            <input name="name" required value="<?= e($edit['name'] ?? '') ?>" />
        </label>
        <label>
            Kode rak
            <input
                name="shelf_code"
                required
                placeholder="Contoh: A-01"
                value="<?= e($edit['shelf_code'] ?? '') ?>"
            />
        </label>
        <button class="button button-primary">Simpan</button>

        <?php if ($edit): ?>

        <a class="button button-secondary" href="categories.php">Batal</a>

        <?php endif; ?>
    </form>
</section>
<section class="panel table-panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>KATEGORI</th>
                    <th>KODE RAK</th>
                    <th>JUMLAH JUDUL</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>

                <tr>
                    <td><b><?= e($r['name']) ?></b></td>
                    <td><?= e($r['shelf_code']) ?></td>
                    <td><?= (int) $r['book_count'] ?></td>
                    <td class="actions">
                        <a href="?edit=<?= $r['id'] ?>">Ubah</a>
                        <form
                            method="post"
                            action="actions/delete_category.php"
                            data-confirm="Hapus kategori ini?"
                        >
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" /><input
                                type="hidden"
                                name="id"
                                value="<?= $r['id'] ?>"
                            /><button class="link-danger">Hapus</button>
                        </form>
                    </td>
                </tr>

                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
