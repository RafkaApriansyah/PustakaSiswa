<?php
require_once __DIR__ . '/config/config.php';
require_role(['admin']);
$pageTitle = 'Pengguna';
$edit = null;
if (isset($_GET['edit'])) {
    $s = db()->prepare('SELECT id,name,email,role FROM users WHERE id=?');
    $s->execute([(int) $_GET['edit']]);
    $edit = $s->fetch() ?: null;
}
$rows = db()->query('SELECT id,name,email,role,active FROM users ORDER BY role,name')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <div>
        <div class="eyebrow">ADMINISTRASI SISTEM</div>
        <h1>Pengguna & role</h1>
        <p>Kelola akun petugas dan anggota perpustakaan.</p>
    </div>
</section>
<section class="panel form-panel">
    <div class="panel-head">
        <div>
            <h2><?= $edit ? 'Ubah pengguna' : 'Tambah pengguna' ?></h2>
            <p>Password disimpan memakai password_hash</p>
        </div>
    </div>
    <form method="post" action="actions/save_user.php" class="form-grid" data-validate novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" />
        <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>" />
        <label>
            Nama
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
            Role
            <select name="role" required>
                <?php foreach (['admin', 'petugas', 'anggota'] as $role): ?>
                <?php $selected = ($edit['role'] ?? 'petugas') === $role ? 'selected' : ''; ?>
                <option value="<?= $role ?>" <?= $selected ?>>
                    <?= ucfirst($role) ?>
                </option>

                <?php endforeach; ?>
            </select>
        </label>
        <label>Kata sandi <?= $edit ? '(kosongkan jika tidak diubah)' : '' ?>
            <input
                name="password"
                type="password"
                <?= $edit ? '' : 'required minlength="8"' ?>
            />
        </label>
        <div class="form-actions">
            <button class="button button-primary">Simpan pengguna</button>

            <?php if ($edit): ?>

            <a class="button button-secondary" href="users.php">Batal</a>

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
                    <th>EMAIL</th>
                    <th>ROLE</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>

                <tr>
                    <td><b><?= e($r['name']) ?></b></td>
                    <td><?= e($r['email']) ?></td>
                    <td><?= ucfirst(e($r['role'])) ?></td>
                    <td><?= $r['active'] ? 'Aktif' : 'Nonaktif' ?></td>
                    <td><a class="link-action" href="?edit=<?= $r['id'] ?>">Ubah</a></td>
                </tr>

                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
