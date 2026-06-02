<?php require_once '../layout.php'; ?>
<?php require_once '../config/database.php'; ?>
<?php
$db = getDB();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jumlah = (int)$_POST['jumlah'];
    $obat_id = (int)$_POST['obat_id'];

    $stokNow = $db->prepare('SELECT stok FROM obat WHERE id = ?');
    $stokNow->execute([$obat_id]);
    $stok = (int)$stokNow->fetch()['stok'];

    if ($jumlah > $stok) {
        $msg = 'error';
    } else {
        $stmt = $db->prepare('INSERT INTO resep (rekam_medis_id, obat_id, jumlah, aturan_pakai) VALUES (?,?,?,?)');
        $stmt->execute([$_POST['rekam_medis_id'], $obat_id, $jumlah, $_POST['aturan_pakai']]);
        $db->prepare('UPDATE obat SET stok = stok - ? WHERE id = ?')->execute([$jumlah, $obat_id]);
        $msg = 'success';
    }
}

if (isset($_GET['delete'])) {
    $db->prepare('DELETE FROM resep WHERE id = ?')->execute([$_GET['delete']]);
}

$rekamList = $db->query('SELECT r.*, p.nama as nama_pasien FROM rekam_medis r JOIN pasien p ON r.pasien_id = p.id ORDER BY r.tanggal DESC')->fetchAll();
$obatList = $db->query('SELECT * FROM obat WHERE stok > 0 ORDER BY nama')->fetchAll();
$resepList = $db->query('SELECT rs.*, o.nama as nama_obat, p.nama as nama_pasien FROM resep rs JOIN obat o ON rs.obat_id = o.id JOIN rekam_medis r ON rs.rekam_medis_id = r.id JOIN pasien p ON r.pasien_id = p.id ORDER BY rs.id DESC')->fetchAll();
?>

<div class="topbar">
    <div class="topbar-title">💊 Resep Obat</div>
    <span class="badge-role"><?= strtoupper($_SESSION['user']['role']) ?></span>
</div>

<?php if ($msg === 'success'): ?>
<div class="alert-success">✓ Resep berhasil disimpan.</div>
<?php elseif ($msg === 'error'): ?>
<div class="alert-danger">✕ Stok obat tidak mencukupi!</div>
<?php endif; ?>

<div class="card-custom mb-4">
    <h6 style="margin-bottom:16px">+ Tambah Resep</h6>
    <form method="POST">
        <label class="form-label">Rekam Medis Pasien</label>
        <select name="rekam_medis_id" class="form-select">
            <?php foreach ($rekamList as $r): ?>
            <option value="<?= $r['id'] ?>"><?= $r['nama_pasien'] ?> — <?= $r['diagnosa'] ?></option>
            <?php endforeach; ?>
        </select>
        <label class="form-label">Obat</label>
        <select name="obat_id" class="form-select">
            <?php foreach ($obatList as $o): ?>
            <option value="<?= $o['id'] ?>"><?= $o['nama'] ?> (Stok: <?= $o['stok'] ?>)</option>
            <?php endforeach; ?>
        </select>
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" placeholder="Jumlah obat" min="1" required>
        <label class="form-label">Aturan Pakai</label>
        <input type="text" name="aturan_pakai" class="form-control" placeholder="Contoh: 3x1 sesudah makan">
        <button type="submit" class="btn-primary-custom w-100">Simpan Resep</button>
    </form>
</div>

<div class="card-custom">
    <h6 style="margin-bottom:16px">Daftar Resep (<?= count($resepList) ?>)</h6>
    <table class="table-custom">
        <thead>
            <tr>
                <th>Pasien</th>
                <th>Obat</th>
                <th>Jumlah</th>
                <th>Aturan Pakai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($resepList)): ?>
            <tr><td colspan="5" style="color:#94a3b8;text-align:center;padding:24px">Belum ada resep</td></tr>
            <?php else: ?>
            <?php foreach ($resepList as $r): ?>
            <tr>
                <td><?= $r['nama_pasien'] ?></td>
                <td><?= $r['nama_obat'] ?></td>
                <td><?= $r['jumlah'] ?></td>
                <td><?= $r['aturan_pakai'] ?></td>
                <td>
                    <a href="?delete=<?= $r['id'] ?>" class="btn-danger-custom" onclick="return confirm('Hapus resep ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once '../config/footer.php'; ?>
