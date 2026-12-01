<?php
require_once __DIR__ . '/config/config.php';
require_role(['admin', 'petugas']);
$pageTitle = 'Anggota';
$edit = null;
if (isset($_GET['edit'])) {
    $s = db()->prepare("SELECT id,name,email,student_id FROM users WHERE id=? AND role='anggota'");
    $s->execute([(int) $_GET['edit']]);
    $edit = $s->fetch() ?: null;
}
$membersQuery = <<<'SQL'
SELECT
    u.id,
    u.name,
    u.email,
    u.student_id,
    u.active,
    COUNT(l.id) AS loans
FROM users AS u
LEFT JOIN loans AS l ON l.member_id = u.id
WHERE u.role = 'anggota'
GROUP BY u.id
ORDER BY u.name
SQL;
$rows = db()->query($membersQuery)->fetchAll();
$passwordHint = $edit
    ? 'Kosongkan kata sandi jika tidak ingin mengubahnya.'
    : 'Tentukan kata sandi awal minimal 8 karakter.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <div>
        <div class="eyebrow">PENGELOLAAN ANGGOTA</div>
        <h1>Anggota perpustakaan</h1>
        <p>Daftarkan siswa dan pantau status keanggotaannya.</p>
    </div>
</section>
<section class="panel form-panel">
    <div class="panel-head">
        <div>
            <h2><?= $edit ? 'Ubah data anggota' : 'Daftarkan anggota' ?></h2>
            <p><?= $passwordHint ?></p>
        </div>
    </div>
    <form method="post" action="actions/save_member.php" class="form-grid" data-validate novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" />
        <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>" />
        <label>
            Nama lengkap
            <input name="name" required value="<?= e($edit['name'] ?? '') ?>" />
        </label>
        <label>
            Email
            <input
                type="email"
                name="email"
                required
                value="<?= e($edit['email'] ?? '') ?>"
            />
        </label>
        <label>
            NIS
            <input name="student_id" required value="<?= e($edit['student_id'] ?? '') ?>" />
        </label>
        <label>Kata sandi <?= $edit ? '(opsional)' : '' ?>
            <input
                name="password"
                type="password"
                minlength="8"
                <?= $edit ? '' : 'required' ?>
            />
        </label>
        <div class="form-actions">
            <button class="button button-primary">Simpan anggota</button>

            <?php if ($edit): ?>

            <a class="button button-secondary" href="members.php">Batal</a>

            <?php endif; ?>
        </div>
    </form>
</section>
<section class="panel table-panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NAMA</th>
                    <th>NIS</th>
                    <th>EMAIL</th>
                    <th>TRANSAKSI</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?> <?php
                $badgeClass = $r['active'] ? 'badge-green' : 'badge-red';
                $statusLabel = $r['active'] ? 'Aktif' : 'Nonaktif';
                ?>

                <tr>
                    <td><b><?= e($r['name']) ?></b></td>
                    <td><?= e($r['student_id']) ?></td>
                    <td><?= e($r['email']) ?></td>
                    <td><?= (int) $r['loans'] ?></td>
                    <td>
                        <span class="badge <?= $badgeClass ?>"><?= $statusLabel ?></span>
                    </td>
                    <td class="actions">
                        <a href="?edit=<?= $r['id'] ?>">Ubah</a>

                        <?php if ($r['active']): ?>

                        <form
                            method="post"
                            action="actions/deactivate_member.php"
                            data-confirm="Nonaktifkan anggota ini?"
                        >
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" /><input
                                type="hidden"
                                name="id"
                                value="<?= $r['id'] ?>"
                            /><button class="link-danger">Nonaktifkan</button>
                        </form>

                        <?php endif; ?>
                    </td>
                </tr>

                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
