<?php require_once '../layout.php'; ?>
<?php require_once '../config/database.php'; ?>
<?php
$db = getDB();
$msg = '';

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $no_rm = 'RM' . date('Ymd') . rand(100,999);
    $stmt = $db->prepare('INSERT INTO pasien (no_rm, nama, tanggal_lahir, jenis_kelamin, alamat, no_hp) VALUES (?,?,?,?,?,?)');
    $stmt->execute([$no_rm, $_POST['nama'], $_POST['tanggal_lahir'], $_POST['jenis_kelamin'], $_POST['alamat'], $_POST['no_hp']]);
    $msg = 'success';
}

// DELETE
if (isset($_GET['delete'])) {
    $db->prepare('DELETE FROM pasien WHERE id = ?')->execute([$_GET['delete']]);
}

$pasienList = $db->query('SELECT * FROM pasien ORDER BY created_at DESC')->fetchAll();
?>

<div class="topbar">
    <div class="topbar-title">👥 Data Pasien</div>
    <span class="badge-role"><?= strtoupper($_SESSION['user']['role']) ?></span>
</div>

<?php if ($msg === 'success'): ?>
<div class="alert-success">✓ Pasien berhasil ditambahkan.</div>
<?php endif; ?>

<div class="card-custom mb-4">
    <h6 style="margin-bottom:16px">+ Tambah Pasien Baru</h6>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" placeholder="Nama pasien" required>
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select">
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
        <label class="form-label">No. HP</label>
        <input type="text" name="no_hp" class="form-control" placeholder="08xx">
        <label class="form-label">Alamat</label>
        <input type="text" name="alamat" class="form-control" placeholder="Alamat lengkap">
        <button type="submit" class="btn-primary-custom w-100">Simpan Pasien</button>
    </form>
</div>

<div class="card-custom">
    <h6 style="margin-bottom:16px">Daftar Pasien (<?= count($pasienList) ?>)</h6>
    <table class="table-custom">
        <thead>
            <tr>
                <th>No. RM</th>
                <th>Nama</th>
                <th>JK</th>
                <th>No. HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pasienList)): ?>
            <tr><td colspan="5" style="color:#94a3b8;text-align:center;padding:24px">Belum ada data pasien</td></tr>
            <?php else: ?>
            <?php foreach ($pasienList as $p): ?>
            <tr>
                <td><?= $p['no_rm'] ?></td>
                <td><?= $p['nama'] ?></td>
                <td><?= $p['jenis_kelamin'] ?></td>
                <td><?= $p['no_hp'] ?></td>
                <td>
                    <a href="?delete=<?= $p['id'] ?>" class="btn-danger-custom" onclick="return confirm('Hapus pasien ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once '../config/footer.php'; ?>
