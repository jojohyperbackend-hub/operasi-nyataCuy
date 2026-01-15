<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Jika sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi';
    } else {

        $stmt = $conn->prepare("
            SELECT id, username, role 
            FROM users 
            WHERE username = ? AND password = ?
            LIMIT 1
        ");
        $stmt->execute([$username, $password]);
        $user = $stmt->fetch();

        if ($user) {

            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../index.php");
            }
            exit;

        } else {
            $error = 'Username atau password salah';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - Operasi Nyata</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

<style>
body{
    background:linear-gradient(135deg,#111827,#1f2933);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:system-ui;
}
.login-card{
    background:#fff;
    border-radius:18px;
    padding:36px;
    width:100%;
    max-width:420px;
    box-shadow:0 30px 60px rgba(0,0,0,.25);
}
.login-title{
    font-weight:800;
}
.btn-login{
    border-radius:12px;
    padding:12px;
    font-weight:600;
}
</style>
</head>
<body>

<div class="login-card" id="loginBox">
    <h3 class="login-title mb-2">Operasi Nyata</h3>
    <p class="text-muted mb-4">Sistem pelaporan kejadian operasional</p>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" autofocus>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control">
        </div>

        <button class="btn btn-dark w-100 btn-login">
            Masuk Sistem
        </button>
    </form>
</div>

<script>
gsap.from("#loginBox",{
    y:40,
    opacity:0,
    duration:.7,
    ease:"power3.out"
});
</script>

</body>
</html>
