<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die('Akses admin saja');
}

$id = $_GET['id'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Arsip Kejadian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

<style>
body {
    background:#111;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    height:100vh;
    font-family:system-ui;
}
.box {
    background:#1c1c1c;
    border-radius:16px;
    padding:40px;
    max-width:420px;
    text-align:center;
}
</style>
</head>
<body>

<div class="box" id="box">
    <h4 class="mb-3">Arsip Kejadian</h4>
    <p class="text-muted">
        Kejadian akan disimpan sebagai arsip dan tidak aktif.
    </p>

    <div class="mt-4">
        <a href="../api/route.php?action=arsip_kejadian&id=<?= $id ?>"
           class="btn btn-danger w-100 mb-2">
            Ya, Arsipkan
        </a>
        <a href="detail.php?id=<?= $id ?>"
           class="btn btn-outline-light w-100">
            Batal
        </a>
    </div>
</div>

<script>
gsap.from("#box",{scale:.9,opacity:0,duration:.6,ease:"power3.out"});
</script>

</body>
</html>
