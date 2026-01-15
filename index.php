<?php
session_start();

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin/dashboard.php');
        exit;
    } else {
        header('Location: kejadian/daftar.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Operasi Nyata</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

<style>
body{
    background:linear-gradient(135deg,#0f172a,#020617);
    color:#fff;
    font-family:system-ui;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}
.card-landing{
    background:rgba(255,255,255,.06);
    backdrop-filter:blur(12px);
    border-radius:20px;
    padding:48px;
    max-width:520px;
    width:100%;
    box-shadow:0 30px 60px rgba(0,0,0,.4);
}
.badge-app{
    background:#22c55e;
    color:#000;
    font-weight:600;
}
.btn-main{
    background:#22c55e;
    border:none;
    color:#000;
    font-weight:600;
    padding:12px 20px;
}
.btn-main:hover{
    background:#16a34a;
}
.small-text{
    color:#cbd5f5;
    font-size:14px;
}
</style>
</head>
<body>

<div class="card-landing" id="card">
    <span class="badge badge-app mb-3">INTERNAL UKM</span>

    <h1 class="fw-bold mb-3">
        Operasi Nyata
    </h1>

    <p class="small-text mb-4">
        Sistem internal untuk mencatat kejadian operasional nyata,
        keputusan darurat, dan pelajaran lapangan UKM.
        <br><br>
        Bukan absensi.  
        Bukan laporan palsu.  
        Ini realita operasional.
    </p>

    <div class="d-grid gap-3">
        <a href="auth/login.php" class="btn btn-main btn-lg">
            Masuk ke Sistem
        </a>
    </div>

    <div class="mt-4 small-text text-center">
        Insight → Keputusan → Pembelajaran
    </div>
</div>

<script>
gsap.from("#card",{
    opacity:0,
    y:40,
    scale:.95,
    duration:.8,
    ease:"power3.out"
});
</script>

</body>
</html>
