<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/helpers.php';
$user = require_login();
$pageTitle = 'E-Katalog';
$categories = db()->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <div>
        <div class="eyebrow">KOLEKSI PERPUSTAKAAN</div>
        <h1>E-Katalog Buku</h1>
        <p>Temukan buku yang ingin kamu baca. Anggota dapat meminjam langsung dari katalog.</p>
    </div>
</section>
<section class="catalog-tools">
    <div class="search-box">
        <span>⌕</span
        ><input id="catalog-search" type="search" placeholder="Cari judul, penulis, atau ISBN..." />
    </div>
    <select id="category-filter">
        <option value="">Semua kategori</option>

        <?php foreach ($categories as $c): ?>

        <option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option>

        <?php endforeach; ?>
    </select>
</section>
<div id="catalog-results" class="book-grid" aria-live="polite">
    <div class="loading">Memuat koleksi...</div>
</div>
<script>
    window.CATALOG_URL = 'actions/catalog_search.php';
    window.CATALOG_ROLE = <?= json_encode($user['role']) ?>;
    window.CATALOG_CSRF = <?= json_encode(csrf_token()) ?>;
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
