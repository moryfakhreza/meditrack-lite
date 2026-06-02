<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user']) && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    header('Location: /login.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediTrack Lite</title>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
    body { background: #f0f4f8; color: #1a202c; margin: 0; display: flex; min-height: 100vh; }
    .sidebar { width: 230px; background: #ffffff; border-right: 1px solid #e2e8f0; padding: 20px 0; position: fixed; height: 100vh; display: flex; flex-direction: column; box-shadow: 2px 0 8px rgba(0,0,0,0.04); }
    .sidebar-brand { font-size: 17px; font-weight: 700; color: #2d9e7f; padding: 0 20px 20px; border-bottom: 1px solid #e2e8f0; margin-bottom: 10px; }
    .sidebar-brand span { font-size: 11px; color: #94a3b8; font-weight: 400; display: block; }
    .nav-link { color: #64748b; font-size: 13px; padding: 10px 20px; display: block; text-decoration: none; transition: all 0.2s; border-left: 3px solid transparent; }
    .nav-link:hover, .nav-link.active { color: #2d9e7f; background: #f0fdf8; border-left: 3px solid #2d9e7f; }
    .nav-section { font-size: 10px; color: #cbd5e1; text-transform: uppercase; letter-spacing: 1px; padding: 16px 20px 6px; }
    .main { margin-left: 230px; flex: 1; padding: 24px; }
    .topbar { background: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 14px 24px; margin: -24px -24px 24px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
    .topbar-title { font-size: 15px; font-weight: 600; color: #1a202c; }
    .badge-role { font-size: 10px; padding: 4px 12px; border-radius: 20px; background: #f0fdf8; color: #2d9e7f; border: 1px solid #a7f3d0; font-weight: 600; }
    .card-custom { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 20px; margin-bottom: 16px; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
    .card-custom h6 { font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 8px; }
    .card-custom .value { font-size: 30px; font-weight: 700; color: #2d9e7f; }
    .table-custom { width: 100%; border-collapse: collapse; font-size: 13px; }
    .table-custom th { background: #f8fafc; color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 0.6px; padding: 10px 14px; border-bottom: 1px solid #e2e8f0; }
    .table-custom td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; color: #1a202c; }
    .table-custom tr:hover td { background: #f0fdf8; }
    .btn-primary-custom { background: #2d9e7f; border: none; color: #fff; font-size: 13px; font-weight: 600; padding: 8px 16px; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; transition: background 0.2s; }
    .btn-primary-custom:hover { background: #1f7a61; color: #fff; }
    .btn-danger-custom { background: transparent; border: 1px solid #fca5a5; color: #ef4444; font-size: 12px; padding: 5px 12px; border-radius: 6px; cursor: pointer; text-decoration: none; }
    .btn-danger-custom:hover { background: #fef2f2; border-color: #ef4444; }
    .btn-secondary-custom { background: transparent; border: 1px solid #e2e8f0; color: #64748b; font-size: 12px; padding: 5px 12px; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; }
    .btn-secondary-custom:hover { border-color: #2d9e7f; color: #2d9e7f; }
    .form-control, .form-select { background: #f8fafc; border: 1px solid #e2e8f0; color: #1a202c; font-size: 13px; padding: 10px 14px; border-radius: 6px; width: 100%; margin-bottom: 12px; }
    .form-control:focus, .form-select:focus { border-color: #2d9e7f; outline: none; box-shadow: 0 0 0 3px rgba(45,158,127,0.1); background: #fff; color: #1a202c; }
    .form-label { font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 6px; display: block; }
    .form-select option { background: #ffffff; color: #1a202c; }
    .alert-danger { background: #fef2f2; border: 1px solid #fca5a5; color: #ef4444; padding: 12px 16px; border-radius: 6px; font-size: 13px; margin-bottom: 16px; }
    .alert-success { background: #f0fdf8; border: 1px solid #a7f3d0; color: #2d9e7f; padding: 12px 16px; border-radius: 6px; font-size: 13px; margin-bottom: 16px; }
    .logout-btn { margin-top: auto; padding: 20px; border-top: 1px solid #e2e8f0; }
</style>
</head>
<body>
<?php if (isset($_SESSION['user'])): ?>
<div class="sidebar">
    <div class="sidebar-brand">⬡ MediTrack <span>Lite v1.0</span></div>
    <?php $role = $_SESSION['user']['role']; ?>

    <div class="nav-section">Main</div>
    <a href="/index.php" class="nav-link">📊 Dashboard</a>

    <?php if ($role === 'admin' || $role === 'resepsionis'): ?>
    <div class="nav-section">Pasien</div>
    <a href="/pages/pasien.php" class="nav-link">👥 Data Pasien</a>
    <a href="/pages/jadwal.php" class="nav-link">📅 Jadwal Dokter</a>
    <?php endif; ?>

    <?php if ($role === 'dokter' || $role === 'admin'): ?>
    <div class="nav-section">Medis</div>
    <a href="/pages/rekam_medis.php" class="nav-link">🗂 Rekam Medis</a>
    <a href="/pages/resep.php" class="nav-link">💊 Resep Obat</a>
    <?php endif; ?>

    <?php if ($role === 'admin'): ?>
    <div class="nav-section">Admin</div>
    <a href="/pages/obat.php" class="nav-link">📦 Manajemen Obat</a>
    <a href="/pages/users.php" class="nav-link">👤 Manajemen User</a>
    <?php endif; ?>

    <div class="logout-btn">
        <a href="/logout.php" class="btn-danger-custom w-100 text-center">Logout</a>
    </div>
</div>
<?php endif; ?>
<div class="main">