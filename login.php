<?php
session_start();
if (isset($_SESSION['user'])) { header('Location: /index.php'); exit; }
require_once 'config/database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && $user['password'] === $password) {
        $_SESSION['user'] = $user;
        header('Location: /index.php'); exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediTrack — Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    * { font-family: 'Inter', sans-serif; }
    body { background: #f0f4f8; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
    .login-box { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 40px; width: 100%; max-width: 380px; box-shadow: 0 4px 24px rgba(0,0,0,0.06); }
    .brand { font-size: 22px; font-weight: 700; color: #2d9e7f; margin-bottom: 4px; }
    .brand span { font-size: 12px; color: #94a3b8; font-weight: 400; display: block; margin-bottom: 28px; }
    .form-control { background: #f8fafc; border: 1px solid #e2e8f0; color: #1a202c; padding: 10px 14px; border-radius: 6px; width: 100%; margin-bottom: 12px; font-size: 14px; }
    .form-control:focus { border-color: #2d9e7f; outline: none; box-shadow: 0 0 0 3px rgba(45,158,127,0.1); background: #fff; }
    .form-label { font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 6px; display: block; }
    .btn-login { background: #2d9e7f; border: none; color: #fff; font-weight: 600; padding: 11px; border-radius: 6px; width: 100%; font-size: 14px; cursor: pointer; margin-top: 4px; transition: background 0.2s; }
    .btn-login:hover { background: #1f7a61; }
    .alert-danger { background: #fef2f2; border: 1px solid #fca5a5; color: #ef4444; padding: 10px 14px; border-radius: 6px; font-size: 13px; margin-bottom: 16px; }
</style>
</head>
<body>
    <div class="login-box">
        <div class="brand">⬡ MediTrack <span>Sistem Manajemen Klinik</span></div>
        <?php if ($error): ?>
        <div class="alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            <button type="submit" class="btn-login">Masuk ke Sistem</button>
        </form>
    </div>
</body>
</html>