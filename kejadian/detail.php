<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['role'])) {
    header('Location: ../auth/login.php');
    exit;
}

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM kejadian WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    die('Kejadian tidak ditemukan');
}

$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Kejadian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

<style>
body { background:#f4f6f8; font-family:system-ui; }
.card-box {
    border:none;
    border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,.08);
}
.title { font-weight:700; }
.label { font-size:13px; color:#666; text-transform:uppercase; }
.value { font-weight:600; }
</style>
</head>
<body>

<div class="container py-5">
    <div class="mb-4" id="header">
        <h3 class="title">Detail Kejadian</h3>
        <small class="text-muted">Kronologi dan evolusi kejadian</small>
    </div>

    <div class="card card-box" id="cardDetail">
        <div class="card-body p-4 p-md-5">

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="label">Jenis Kejadian</div>
                    <div class="value"><?= ucfirst($data['jenis']) ?></div>
                </div>
                <div class="col-md-6">
                    <div class="label">Dampak</div>
                    <div class="value"><?= ucfirst($data['dampak']) ?></div>
                </div>
            </div>

            <div class="mb-4">
                <div class="label">Tindakan Awal</div>
                <div><?= nl2br(htmlspecialchars($data['aksi_awal'])) ?></div>
            </div>

            <?php if (!empty($data['hasil_akhir'])): ?>
            <div class="mb-4">
                <div class="label">Hasil Akhir</div>
                <div><?= nl2br(htmlspecialchars($data['hasil_akhir'])) ?></div>
            </div>
            <?php endif; ?>

            <?php if (!empty($data['pelajaran'])): ?>
            <div class="mb-4">
                <div class="label">Pelajaran</div>
                <div><?= nl2br(htmlspecialchars($data['pelajaran'])) ?></div>
            </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between">
                <a href="daftar.php" class="btn btn-outline-secondary">Kembali</a>

                <div>
                    <a href="lanjut.php?id=<?= $id ?>" class="btn btn-primary">
                        Tambah Hasil / Pelajaran
                    </a>

                    <?php if ($role === 'admin'): ?>
                        <a href="arsip.php?id=<?= $id ?>" class="btn btn-outline-danger">
                            Arsip
                        </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
gsap.from("#header",{y:-20,opacity:0,duration:.6});
gsap.from("#cardDetail",{y:30,opacity:0,duration:.8,delay:.2});
</script>

</body>
</html>
