<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if ($_SESSION['role'] !== 'admin') {
    die('Akses admin saja');
}

$sql = "
SELECT dampak, COUNT(*) total
FROM kejadian
WHERE is_arsip = 0
GROUP BY dampak
ORDER BY FIELD(dampak,'besar','sedang','kecil')
";
$data = $conn->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dampak Operasional</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

<style>
body{background:#f4f6f8;font-family:system-ui}
.card-insight{
    border:none;border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,.08)
}
.badge-big{background:#dc3545}
.badge-mid{background:#ffc107;color:#000}
.badge-small{background:#198754}
</style>
</head>
<body>

<div class="container py-5">
    <h3 class="fw-bold mb-4" id="title">Dampak Kejadian Operasional</h3>

    <div class="row g-4">
        <?php foreach($data as $row): 
            $badge = match($row['dampak']){
                'besar'=>'badge-big',
                'sedang'=>'badge-mid',
                default=>'badge-small'
            };
        ?>
        <div class="col-md-4 insight-card">
            <div class="card card-insight p-4 text-center">
                <span class="badge <?= $badge ?> mb-2">
                    <?= strtoupper($row['dampak']) ?>
                </span>
                <div class="fs-1 fw-bold">
                    <?= $row['total'] ?>
                </div>
                <div class="text-muted">
                    kejadian
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
gsap.from("#title",{y:-20,opacity:0,duration:.6});
gsap.from(".insight-card",{scale:.95,opacity:0,stagger:.15,duration:.5});
</script>

</body>
</html>
