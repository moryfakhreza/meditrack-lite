<?php require_once '../layout.php'; ?>
<?php require_once '../config/database.php'; ?>
<?php
$db = getDB();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare('INSERT INTO rekam_medis (pasien_id, dokter_id, keluhan, diagnosa, catatan) VALUES (?,?,?,?,?)');
    $stmt->execute([$_POST['pasien_id'], $_SESSION['user']['id'], $_POST['keluhan'], $_POST['diagnosa'], $_POST['catatan']]);
    $msg = 'success';
}

if (isset($_GET['delete'])) {
    $db->prepare('DELETE FROM rekam_medis WHERE id = ?')->execute([$_GET['delete']]);
}

$pasienList = $db->query('SELECT * FROM pasien ORDER BY nama')->fetchAll();
$rekamList = $db->query('SELECT r.*, p.nama as nama_pasien, u.nama as nama_dokter FROM rekam_medis r JOIN pasien p ON r.pasien_id = p.id JOIN users u ON r.dokter_id = u.id ORDER BY r.tanggal DESC')->fetchAll();
?>

<div class="topbar">
    <div class="topbar-title">🗂 Rekam Medis</div>
    <span class="badge-role"><?= strtoupper($_SESSION['user']['role']) ?></span>
</div>

<?php if ($msg === 'success'): ?>
<div class="alert-success">✓ Rekam medis berhasil disimpan.</div>
<?php endif; ?>

<div class="card-custom mb-4">
    <h6 style="margin-bottom:16px">+ Tambah Rekam Medis</h6>
    <form method="POST">
        <label class="form-label">Pasien</label>
        <select name="pasien_id" class="form-select">
            <?php foreach ($pasienList as $p): ?>
            <option value="<?= $p['id'] ?>"><?= $p['nama'] ?> — <?= $p['no_rm'] ?></option>
            <?php endforeach; ?>
        </select>
        <label class="form-label">Keluhan</label>
        <input type="text" name="keluhan" class="form-control" placeholder="Keluhan pasien" required>
        <label class="form-label">Diagnosa</label>
        <input type="text" name="diagnosa" class="form-control" placeholder="Diagnosa dokter" required>
        <label class="form-label">Catatan</label>
        <input type="text" name="catatan" class="form-control" placeholder="Catatan tambahan">
        <button type="submit" class="btn-primary-custom w-100">Simpan Rekam Medis</button>
    </form>
</div>

<div class="card-custom">
    <h6 style="margin-bottom:16px">Daftar Rekam Medis (<?= count($rekamList) ?>)</h6>
    <table class="table-custom">
        <thead>
            <tr>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Keluhan</th>
                <th>Diagnosa</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rekamList)): ?>
            <tr><td colspan="6" style="color:#94a3b8;text-align:center;padding:24px">Belum ada rekam medis</td></tr>
            <?php else: ?>
            <?php foreach ($rekamList as $r): ?>
            <tr>
                <td><?= $r['nama_pasien'] ?></td>
                <td><?= $r['nama_dokter'] ?></td>
                <td><?= $r['keluhan'] ?></td>
                <td><?= $r['diagnosa'] ?></td>
                <td><?= date('d M Y', strtotime($r['tanggal'])) ?></td>
                <td>
                    <a href="?delete=<?= $r['id'] ?>" class="btn-danger-custom" onclick="return confirm('Hapus rekam medis ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once '../config/footer.php'; ?>
