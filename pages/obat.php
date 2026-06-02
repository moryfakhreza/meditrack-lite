<?php require_once '../layout.php'; ?>
<?php require_once '../config/database.php'; ?>
<?php
$db = getDB();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add') {
    $stmt = $db->prepare('INSERT INTO obat (nama, satuan, stok, harga) VALUES (?,?,?,?)');
    $stmt->execute([$_POST['nama'], $_POST['satuan'], $_POST['stok'], $_POST['harga']]);
    $msg = 'success';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'edit') {
    $stmt = $db->prepare('UPDATE obat SET nama=?, satuan=?, stok=?, harga=? WHERE id=?');
    $stmt->execute([$_POST['nama'], $_POST['satuan'], $_POST['stok'], $_POST['harga'], $_POST['id']]);
    $msg = 'updated';
}

if (isset($_GET['delete'])) {
    $db->prepare('DELETE FROM obat WHERE id = ?')->execute([$_GET['delete']]);
}

$obatList = $db->query('SELECT * FROM obat ORDER BY nama')->fetchAll();
?>

<div class="topbar">
    <div class="topbar-title">📦 Manajemen Obat</div>
    <span class="badge-role"><?= strtoupper($_SESSION['user']['role']) ?></span>
</div>

<?php if ($msg === 'success'): ?>
<div class="alert-success">✓ Obat berhasil ditambahkan.</div>
<?php elseif ($msg === 'updated'): ?>
<div class="alert-success">✓ Obat berhasil diupdate.</div>
<?php endif; ?>

<div class="card-custom mb-4">
    <h6 style="margin-bottom:16px">+ Tambah Obat</h6>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <label class="form-label">Nama Obat</label>
        <input type="text" name="nama" class="form-control" placeholder="Nama obat" required>
        <label class="form-label">Satuan</label>
        <select name="satuan" class="form-select">
            <option value="Tablet">Tablet</option>
            <option value="Kapsul">Kapsul</option>
            <option value="Botol">Botol</option>
            <option value="Ampul">Ampul</option>
            <option value="Tube">Tube</option>
        </select>
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" placeholder="Jumlah stok" min="0" required>
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" class="form-control" placeholder="Harga per satuan" min="0" required>
        <button type="submit" class="btn-primary-custom w-100">Simpan Obat</button>
    </form>
</div>

<div class="card-custom">
    <h6 style="margin-bottom:16px">Daftar Obat (<?= count($obatList) ?>)</h6>
    <table class="table-custom">
        <thead>
            <tr>
                <th>Nama Obat</th>
                <th>Satuan</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($obatList)): ?>
            <tr><td colspan="5" style="color:#94a3b8;text-align:center;padding:24px">Belum ada obat</td></tr>
            <?php else: ?>
            <?php foreach ($obatList as $o): ?>
            <tr>
                <td><?= $o['nama'] ?></td>
                <td><?= $o['satuan'] ?></td>
                <td><?= $o['stok'] <= 10 ? '<span style="color:#ef4444;font-weight:600">'.$o['stok'].'</span>' : $o['stok'] ?></td>
                <td>Rp <?= number_format($o['harga'],0,',','.') ?></td>
                <td>
                    <a href="?delete=<?= $o['id'] ?>" class="btn-danger-custom" onclick="return confirm('Hapus obat ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once '../config/footer.php'; ?>
