<?php
session_start();

// Proteksi login
if (!isset($_SESSION['role'])) {
    header('Location: ../auth/login.php');
    exit;
}

$username = $_SESSION['username'] ?? 'Unknown';
$role     = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catat Kejadian | Operasi Nyata</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- GSAP -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

    <style>
        body {
            background: #f4f6f8;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .card-form {
            border: none;
            border-radius: 16px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.08);
        }

        .page-title {
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 12px;
        }

        .btn-primary {
            border-radius: 12px;
            padding: 12px 18px;
            font-weight: 600;
        }

        .badge-role {
            border-radius: 10px;
            font-size: 12px;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4" id="pageHeader">
        <div>
            <h3 class="page-title mb-1">Catat Kejadian Operasional</h3>
            <small class="text-muted">
                Catat realita lapangan, bukan laporan palsu
            </small>
        </div>

        <div class="text-end">
            <span class="badge bg-dark badge-role">
                <?= htmlspecialchars($role) ?>
            </span>
            <div class="small text-muted">
                <?= htmlspecialchars($username) ?>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card card-form" id="formCard">
        <div class="card-body p-4 p-md-5">

            <form method="POST" action="../api/route.php?action=tambah_kejadian">

                <!-- Jenis Kejadian -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Jenis Kejadian</label>
                    <select name="jenis" class="form-select" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="masalah">Masalah Operasional</option>
                        <option value="keputusan">Keputusan Mendadak</option>
                        <option value="kesalahan">Kesalahan Proses</option>
                        <option value="pelanggan">Kejadian Pelanggan</option>
                    </select>
                </div>

                <!-- Tingkat Dampak -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Tingkat Dampak</label>
                    <select name="dampak" class="form-select" required>
                        <option value="">-- Pilih Dampak --</option>
                        <option value="kecil">Kecil</option>
                        <option value="sedang">Sedang</option>
                        <option value="besar">Besar</option>
                    </select>
                </div>

                <!-- Aksi Awal -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Tindakan Saat Kejadian</label>
                    <textarea
                        name="aksi"
                        class="form-control"
                        rows="3"
                        placeholder="Apa yang langsung dilakukan di lapangan?"
                        required></textarea>
                </div>

                <!-- Catatan Tambahan -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
                    <textarea
                        name="catatan"
                        class="form-control"
                        rows="3"
                        placeholder="Detail tambahan jika ada"></textarea>
                </div>

                <!-- Submit -->
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        Simpan Kejadian
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
    // GSAP ANIMATION
    gsap.from("#pageHeader", {
        duration: 0.7,
        y: -20,
        opacity: 0,
        ease: "power3.out"
    });

    gsap.from("#formCard", {
        duration: 0.8,
        y: 30,
        opacity: 0,
        delay: 0.2,
        ease: "power3.out"
    });

    gsap.from(".form-label, .form-control, .form-select, .btn", {
        duration: 0.6,
        opacity: 0,
        y: 10,
        stagger: 0.08,
        delay: 0.4,
        ease: "power2.out"
    });
</script>

</body>
</html>
