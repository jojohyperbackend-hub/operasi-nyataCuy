<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die('Akses admin saja');
}

/*
|--------------------------------------------------------------------------
| INSIGHT QUERIES
|--------------------------------------------------------------------------
*/

$totalKejadian = $conn->query(
    "SELECT COUNT(*) FROM kejadian WHERE is_arsip = 0"
)->fetchColumn();

$kejadianRawan = $conn->query(
    "SELECT COUNT(*) FROM kejadian WHERE status='masih rawan' AND is_arsip=0"
)->fetchColumn();

$kejadianTerulang = $conn->query(
    "SELECT COUNT(*) FROM kejadian WHERE status='terulang' AND is_arsip=0"
)->fetchColumn();

$dampakTerbesar = $conn->query(
    "SELECT dampak, COUNT(*) total 
     FROM kejadian 
     WHERE is_arsip = 0 
     GROUP BY dampak 
     ORDER BY FIELD(dampak,'besar','sedang','kecil') 
     LIMIT 1"
)->fetch();

$jenisDominan = $conn->query(
    "SELECT jenis, COUNT(*) total 
     FROM kejadian 
     WHERE is_arsip = 0 
     GROUP BY jenis 
     ORDER BY total DESC 
     LIMIT 1"
)->fetch();

$jamRawan = $conn->query(
    "SELECT HOUR(created_at) jam, COUNT(*) total 
     FROM kejadian 
     WHERE is_arsip = 0 
     GROUP BY jam 
     ORDER BY total DESC 
     LIMIT 1"
)->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Operasi Nyata</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

<style>
body{background:#f4f6f8;font-family:system-ui}
.card-insight{
    border:none;border-radius:18px;
    box-shadow:0 20px 40px rgba(0,0,0,.08);
    padding:26px;height:100%;
}
.label{font-size:12px;text-transform:uppercase;color:#777}
.big{font-size:36px;font-weight:800}
.action-card{
    background:#fff;border-radius:16px;
    padding:22px;box-shadow:0 15px 30px rgba(0,0,0,.06);
    transition:.3s
}
.action-card:hover{transform:translateY(-4px)}
a{text-decoration:none;color:#000}
</style>
</head>
<body>

<div class="container py-5">

<!-- HEADER -->
<div class="mb-5" id="header">
    <h2 class="fw-bold mb-1">Admin Insight Panel</h2>
    <div class="text-muted">Kontrol penuh operasional UKM</div>
</div>

<!-- INSIGHT SUMMARY -->
<div class="row g-4 mb-5">
    <div class="col-md-3 insight">
        <div class="card-insight">
            <div class="label">Kejadian Aktif</div>
            <div class="big"><?= $totalKejadian ?></div>
        </div>
    </div>

    <div class="col-md-3 insight">
        <div class="card-insight">
            <div class="label">Masih Rawan</div>
            <div class="big text-warning"><?= $kejadianRawan ?></div>
        </div>
    </div>

    <div class="col-md-3 insight">
        <div class="card-insight">
            <div class="label">Terulang</div>
            <div class="big text-danger"><?= $kejadianTerulang ?></div>
        </div>
    </div>

    <div class="col-md-3 insight">
        <div class="card-insight">
            <div class="label">Jam Paling Rawan</div>
            <div class="big">
                <?= isset($jamRawan['jam']) ? sprintf('%02d:00',$jamRawan['jam']) : '-' ?>
            </div>
        </div>
    </div>
</div>

<!-- QUICK ACTION -->
<h5 class="fw-bold mb-3">Quick Action</h5>
<div class="row g-4 mb-5">
    <div class="col-md-4 action">
        <a href="../kejadian/tambah.php">
            <div class="action-card">
                <h6 class="fw-bold">Tambah Kejadian</h6>
                <p class="text-muted mb-0">Catat kejadian operasional baru</p>
            </div>
        </a>
    </div>

    <div class="col-md-4 action">
        <a href="../kejadian/daftar.php">
            <div class="action-card">
                <h6 class="fw-bold">Kelola Kejadian</h6>
                <p class="text-muted mb-0">Edit, hapus, arsip kejadian</p>
            </div>
        </a>
    </div>

    <div class="col-md-4 action">
        <a href="../insight/pola.php">
            <div class="action-card">
                <h6 class="fw-bold">Insight Operasional</h6>
                <p class="text-muted mb-0">Pola, waktu, dampak</p>
            </div>
        </a>
    </div>
</div>

<!-- ADMIN CONTROL -->
<h5 class="fw-bold mb-3">Admin Control</h5>
<div class="row g-4">
    <div class="col-md-4 control">
        <a href="../admin/reset_status.php">
            <div class="action-card">
                <h6 class="fw-bold">Reset Status</h6>
                <p class="text-muted mb-0">Reset status kejadian tertentu</p>
            </div>
        </a>
    </div>

    <div class="col-md-4 control">
        <a href="../admin/arsip_massal.php">
            <div class="action-card">
                <h6 class="fw-bold">Arsip Massal</h6>
                <p class="text-muted mb-0">Tutup kejadian lama</p>
            </div>
        </a>
    </div>

    <div class="col-md-4 control">
        <a href="../admin/hapus_permanen.php">
            <div class="action-card">
                <h6 class="fw-bold text-danger">Hapus Permanen</h6>
                <p class="text-muted mb-0">⚠ Admin only</p>
            </div>
        </a>
    </div>
</div>

</div>

<script>
gsap.from("#header",{y:-20,opacity:0,duration:.6});
gsap.from(".insight",{y:30,opacity:0,stagger:.15,duration:.6});
gsap.from(".action",{opacity:0,y:20,stagger:.15,duration:.5,delay:.3});
gsap.from(".control",{opacity:0,y:20,stagger:.15,duration:.5,delay:.6});
</script>

</body>
</html>
