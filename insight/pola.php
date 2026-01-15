<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if ($_SESSION['role'] !== 'admin') {
    die('Akses admin saja');
}

$sql = "
SELECT jenis, COUNT(*) total
FROM kejadian
WHERE is_arsip = 0
GROUP BY jenis
ORDER BY total DESC
";
$data = $conn->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pola Masalah</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

<style>
body{background:#f4f6f8;font-family:system-ui}
.card-insight{
    border:none;border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,.08)
}
.big-number{font-size:32px;font-weight:800}
</style>
</head>
<body>

<div class="container py-5">
    <h3 class="fw-bold mb-4" id="title">Pola Kejadian Operasional</h3>

    <div class="row g-4">
        <?php foreach($data as $i => $row): ?>
        <div class="col-md-4 insight-card">
            <div class="card card-insight p-4">
                <div class="text-muted text-uppercase small">
                    <?= ucfirst($row['jenis']) ?>
                </div>
                <div class="big-number">
                    <?= $row['total'] ?>x
                </div>
                <div class="text-muted small">
                    kejadian tercatat
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
gsap.from("#title",{y:-20,opacity:0,duration:.6});
gsap.from(".insight-card",{y:30,opacity:0,stagger:.15,duration:.6});
</script>

</body>
</html>
