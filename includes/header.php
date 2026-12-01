<?php
$user = current_user();
$active = basename($_SERVER['PHP_SELF']);
$notice = take_flash();
?>
<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title><?= e($pageTitle ?? APP_NAME) ?> · <?= APP_NAME ?></title>
        <link rel="stylesheet" href="assets/css/style.css?v=4" />
    </head>

    <body>
        <header class="topbar">
            <a class="brand" href="index.php">
                <img class="brand-logo" src="assets/images/pustaka-siswa-logo.png" alt="Pustaka Siswa" />
            </a>
            <button class="menu-toggle" aria-label="Buka menu">☰</button>

            <?php if ($user): ?>

            <div class="profile">
                <span class="avatar"><?= e(strtoupper(substr($user['name'], 0, 1))) ?></span>
                <span>
                    <?= e($user['name']) ?>
                    <small><?= e(ucfirst($user['role'])) ?></small>
                </span>
                <a class="logout" href="logout.php">Keluar</a>
            </div>

            <?php endif; ?>

        </header>

        <?php if ($user): ?>

        <aside class="sidebar">
            <div class="nav-caption">MENU UTAMA</div>
            <a
                class="nav-link <?= $active === 'index.php' ? 'active' : '' ?>"
                href="index.php"
            >
                <span>▦</span> Ringkasan
            </a>
            <a
                class="nav-link <?= $active === 'catalog.php' ? 'active' : '' ?>"
                href="catalog.php"
            >
                <span>⌕</span> E-Katalog
            </a>

            <?php if (in_array($user['role'], ['admin', 'petugas'], true)): ?>

            <div class="nav-caption">PENGELOLAAN</div>
            <a
                class="nav-link <?= $active === 'books.php' ? 'active' : '' ?>"
                href="books.php"
            >
                <span>▤</span> Data Buku
            </a>
            <a
                class="nav-link <?= $active === 'categories.php' ? 'active' : '' ?>"
                href="categories.php"
            >
                <span>◫</span> Kategori & Rak
            </a>
            <a
                class="nav-link <?= $active === 'members.php' ? 'active' : '' ?>"
                href="members.php"
            >
                <span>♙</span> Anggota
            </a>
            <a
                class="nav-link <?= $active === 'loans.php' ? 'active' : '' ?>"
                href="loans.php"
            >
                <span>⇄</span> Sirkulasi
            </a>
            <a
                class="nav-link <?= $active === 'reports.php' ? 'active' : '' ?>"
                href="reports.php"
            >
                <span>▥</span> Laporan
            </a>

            <?php endif; if ($user['role'] === 'admin'): ?>

            <a
                class="nav-link <?= $active === 'users.php' ? 'active' : '' ?>"
                href="users.php"
            >
                <span>⚙</span> Pengguna
            </a>

            <?php endif; ?>

            <div class="sidebar-note">
                <b>Butuh bantuan?</b>
                <p>Hubungi petugas perpustakaan untuk bantuan peminjaman.</p>
            </div>
        </aside>

        <?php endif; ?>

        <main class="main <?= $user ? 'with-sidebar' : '' ?>">
            <?php if ($notice): ?>

            <div
                class="alert alert-<?= e($notice['type']) ?>"
                role="status"
            >
                <?= e($notice['message']) ?>
            </div>

            <?php endif; ?>
