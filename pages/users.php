<?php require_once '../layout.php'; ?>
<?php require_once '../config/database.php'; ?>
<?php
if ($_SESSION['user']['role'] !== 'admin') { header('Location: /index.php'); exit; }
$db = getDB();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add') {
    $stmt = $db->prepare('INSERT INTO users (nama, username, password, role) VALUES (?,?,?,?)');
    $stmt->execute([$_POST['nama'], $_POST['username'], $_POST['password'], $_POST['role']]);
    $msg = 'success';
}

if (isset($_GET['delete']) && $_GET['delete'] != $_SESSION['user']['id']) {
    $db->prepare('DELETE FROM users WHERE id = ?')->execute([$_GET['delete']]);
}

$userList = $db->query('SELECT * FROM users ORDER BY role, nama')->fetchAll();
?>

<div class="topbar">
    <div class="topbar-title">👤 Manajemen User</div>
    <span class="badge-role">ADMIN</span>
</div>

<?php if ($msg === 'success'): ?>
<div class="alert-success">✓ User berhasil ditambahkan.</div>
<?php endif; ?>

<div class="card-custom mb-4">
    <h6 style="margin-bottom:16px">+ Tambah User</h6>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" placeholder="Nama lengkap" required>
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Username login" required>
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <label class="form-label">Role</label>
        <select name="role" class="form-select">
            <option value="admin">Admin</option>
            <option value="dokter">Dokter</option>
            <option value="resepsionis">Resepsionis</option>
        </select>
        <button type="submit" class="btn-primary-custom w-100">Simpan User</button>
    </form>
</div>

<div class="card-custom">
    <h6 style="margin-bottom:16px">Daftar User (<?= count($userList) ?>)</h6>
    <table class="table-custom">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($userList as $u): ?>
            <tr>
                <td><?= $u['nama'] ?></td>
                <td><?= $u['username'] ?></td>
                <td>
                    <span style="
                        background: <?= $u['role']==='admin' ? '#ef444422' : ($u['role']==='dokter' ? '#2d9e7f22' : '#f59e0b22') ?>;
                        color: <?= $u['role']==='admin' ? '#ef4444' : ($u['role']==='dokter' ? '#2d9e7f' : '#f59e0b') ?>;
                        border: 1px solid <?= $u['role']==='admin' ? '#ef4444' : ($u['role']==='dokter' ? '#2d9e7f' : '#f59e0b') ?>;
                        padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;">
                        <?= strtoupper($u['role']) ?>
                    </span>
                </td>
                <td>
                    <?php if ($u['id'] != $_SESSION['user']['id']): ?>
                    <a href="?delete=<?= $u['id'] ?>" class="btn-danger-custom" onclick="return confirm('Hapus user ini?')">Hapus</a>
                    <?php else: ?>
                    <span style="color:#94a3b8;font-size:12px">Anda</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../config/footer.php'; ?>
