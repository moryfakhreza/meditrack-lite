<?php require_once 'layout.php'; ?>
<?php require_once 'config/database.php'; ?>
<?php
$db = getDB();
$role = $_SESSION['user']['role'];
$totalPasien = $db->query('SELECT COUNT(*) as c FROM pasien')->fetch()['c'];
$totalTransaksi = $db->query('SELECT COUNT(*) as c FROM rekam_medis')->fetch()['c'];
$totalObat = $db->query('SELECT COUNT(*) as c FROM obat')->fetch()['c'];
$totalUser = $db->query('SELECT COUNT(*) as c FROM users')->fetch()['c'];
$recentPasien = $db->query('SELECT * FROM pasien ORDER BY created_at DESC LIMIT 5')->fetchAll();
?>
<div class="topbar">
    <div class="topbar-title">📊 Dashboard</div>
    <span class="badge-role"><?= strtoupper($role) ?> — <?= $_SESSION['user']['nama'] ?></span>
</div>
<div class="row g-3 mb-4">
    <div class="col-6">
        <div class="card-custom">
            <h6>Total Pasien</h6>
            <div class="value"><?= $totalPasien ?></div>
        </div>
    </div>
    <div class="col-6">
        <div class="card-custom">
            <h6>Rekam Medis</h6>
            <div class="value"><?= $totalTransaksi ?></div>
        </div>
    </div>
    <div class="col-6">
        <div class="card-custom">
            <h6>Jenis Obat</h6>
            <div class="value"><?= $totalObat ?></div>
        </div>
    </div>
    <div class="col-6">
        <div class="card-custom">
            <h6>Total User</h6>
            <div class="value"><?= $totalUser ?></div>
        </div>
    </div>
</div>
<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 style="margin:0">Pasien Terbaru</h6>
        <a href="/pages/pasien.php" class="btn-secondary-custom">Lihat Semua</a>
    </div>
    <table class="table-custom">
        <thead>
            <tr>
                <th>No. RM</th>
                <th>Nama</th>
                <th>No. HP</th>
                <th>Terdaftar</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($recentPasien)): ?>
            <tr><td colspan="4" style="color:#94a3b8;text-align:center;padding:24px">Belum ada data pasien</td></tr>
            <?php else: ?>
            <?php foreach ($recentPasien as $p): ?>
            <tr>
                <td><?= $p['no_rm'] ?></td>
                <td><?= $p['nama'] ?></td>
                <td><?= $p['no_hp'] ?></td>
                <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once 'config/footer.php'; ?>
