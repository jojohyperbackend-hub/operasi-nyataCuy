<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if ($_SESSION['role'] !== 'admin') {
    die('Akses admin saja');
}

$sql = "
SELECT HOUR(created_at) jam, COUNT(*) total
FROM kejadian
WHERE is_arsip = 0
GROUP BY jam
ORDER BY total DESC
";
$data = $conn->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Waktu Rawan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

<style>
body{background:#f4f6f8;font-family:system-ui}
.card-insight{
    border:none;border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,.08)
}
</style>
</head>
<body>

<div class="container py-5">
    <h3 class="fw-bold mb-4" id="title">Waktu Operasional Rawan</h3>

    <div class="card card-insight p-4">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Jam</th>
                    <th>Total Kejadian</th>
                    <th>Indikasi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data as $row): ?>
                <tr class="row-item">
                    <td><?= sprintf('%02d:00', $row['jam']) ?></td>
                    <td><strong><?= $row['total'] ?></strong></td>
                    <td class="text-muted">Perlu perhatian</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
gsap.from("#title",{y:-20,opacity:0,duration:.6});
gsap.from(".row-item",{opacity:0,y:20,stagger:.1,duration:.4});
</script>

</body>
</html>
