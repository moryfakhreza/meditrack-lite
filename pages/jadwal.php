<?php require_once '../layout.php'; ?>
<?php require_once '../config/database.php'; ?>
<?php
$db = getDB();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare('INSERT INTO jadwal_dokter (dokter_id, hari, jam_mulai, jam_selesai) VALUES (?,?,?,?)');
    $stmt->execute([$_POST['dokter_id'], $_POST['hari'], $_POST['jam_mulai'], $_POST['jam_selesai']]);
    $msg = 'success';
}

if (isset($_GET['delete'])) {
    $db->prepare('DELETE FROM jadwal_dokter WHERE id = ?')->execute([$_GET['delete']]);
}

$dokterList = $db->query("SELECT * FROM users WHERE role = 'dokter'")->fetchAll();
$jadwalList = $db->query('SELECT j.*, u.nama as nama_dokter FROM jadwal_dokter j JOIN users u ON j.dokter_id = u.id ORDER BY j.hari')->fetchAll();
$hariList = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
?>

<div class="topbar">
    <div class="topbar-title">📅 Jadwal Dokter</div>
    <span class="badge-role"><?= strtoupper($_SESSION['user']['role']) ?></span>
</div>

<?php if ($msg === 'success'): ?>
<div class="alert-success">✓ Jadwal berhasil ditambahkan.</div>
<?php endif; ?>

<div class="card-custom mb-4">
    <h6 style="margin-bottom:16px">+ Tambah Jadwal</h6>
    <form method="POST">
        <label class="form-label">Dokter</label>
        <select name="dokter_id" class="form-select">
            <?php foreach ($dokterList as $d): ?>
            <option value="<?= $d['id'] ?>"><?= $d['nama'] ?></option>
            <?php endforeach; ?>
        </select>
        <label class="form-label">Hari</label>
        <select name="hari" class="form-select">
            <?php foreach ($hariList as $h): ?>
            <option value="<?= $h ?>"><?= $h ?></option>
            <?php endforeach; ?>
        </select>
        <label class="form-label">Jam Mulai</label>
        <input type="time" name="jam_mulai" class="form-control" required>
        <label class="form-label">Jam Selesai</label>
        <input type="time" name="jam_selesai" class="form-control" required>
        <button type="submit" class="btn-primary-custom w-100">Simpan Jadwal</button>
    </form>
</div>

<div class="card-custom">
    <h6 style="margin-bottom:16px">Daftar Jadwal (<?= count($jadwalList) ?>)</h6>
    <table class="table-custom">
        <thead>
            <tr>
                <th>Dokter</th>
                <th>Hari</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($jadwalList)): ?>
            <tr><td colspan="5" style="color:#94a3b8;text-align:center;padding:24px">Belum ada jadwal</td></tr>
            <?php else: ?>
            <?php foreach ($jadwalList as $j): ?>
            <tr>
                <td><?= $j['nama_dokter'] ?></td>
                <td><?= $j['hari'] ?></td>
                <td><?= $j['jam_mulai'] ?></td>
                <td><?= $j['jam_selesai'] ?></td>
                <td>
                    <a href="?delete=<?= $j['id'] ?>" class="btn-danger-custom" onclick="return confirm('Hapus jadwal ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once '../config/footer.php'; ?>
