<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['role'])) {
    header('Location: ../auth/login.php');
    exit;
}

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT id FROM kejadian WHERE id=?");
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    die('Kejadian tidak ditemukan');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Evolusi Kejadian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

<style>
body { background:#f4f6f8; font-family:system-ui; }
.card-form {
    border:none;
    border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,.08);
}
</style>
</head>
<body>

<div class="container py-5">
    <h3 class="mb-4 fw-bold" id="header">Lanjutan Kejadian</h3>

    <div class="card card-form" id="formCard">
        <div class="card-body p-4 p-md-5">

            <form method="POST" action="../api/route.php?action=lanjut_kejadian">
                <input type="hidden" name="id" value="<?= $id ?>">

                <div class="mb-4">
                    <label class="form-label fw-semibold">Hasil Akhir</label>
                    <textarea name="hasil" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Pelajaran yang Didapat</label>
                    <textarea name="pelajaran" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Kejadian</label>
                    <select name="status" class="form-select">
                        <option value="selesai">Selesai</option>
                        <option value="masih rawan">Masih Rawan</option>
                        <option value="terulang">Terulang</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="detail.php?id=<?= $id ?>" class="btn btn-outline-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Evolusi
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
gsap.from("#header",{y:-20,opacity:0,duration:.6});
gsap.from("#formCard",{y:30,opacity:0,duration:.8,delay:.2});
</script>

</body>
</html>
