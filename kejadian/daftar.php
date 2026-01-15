<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Proteksi login
if (!isset($_SESSION['role'])) {
    header('Location: ../auth/login.php');
    exit;
}

$role     = $_SESSION['role'];
$username = $_SESSION['username'] ?? 'Unknown';

// Ambil data kejadian
$stmt = $conn->query("
    SELECT id, jenis, dampak, status, created_at 
    FROM kejadian
    ORDER BY created_at DESC
");
$kejadian = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kejadian | Operasi Nyata</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- GSAP -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

    <style>
        body {
            background: #f4f6f8;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .page-title {
            font-weight: 700;
            letter-spacing: -0.4px;
        }

        .card-table {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .table th {
            font-size: 13px;
            text-transform: uppercase;
            color: #666;
        }

        .badge {
            border-radius: 10px;
            padding: 6px 10px;
            font-weight: 600;
            font-size: 12px;
        }

        .action-btn {
            border-radius: 10px;
            padding: 6px 10px;
            font-size: 13px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <!-- HEADER -->
    <div class="top-bar mb-4" id="pageHeader">
        <div>
            <h3 class="page-title mb-1">Kejadian Operasional</h3>
            <small class="text-muted">
                Catatan realita lapangan yang benar-benar terjadi
            </small>
        </div>

        <div class="text-end">
            <div class="fw-semibold"><?= htmlspecialchars($username) ?></div>
            <span class="badge bg-dark"><?= htmlspecialchars($role) ?></span>
            <div class="mt-2">
                <a href="tambah.php" class="btn btn-primary btn-sm">
                    + Tambah Kejadian
                </a>
                <a href="../auth/logout.php" class="btn btn-outline-secondary btn-sm">
                    Logout
                </a>
            </div>
        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="card card-table" id="tableCard">
        <div class="card-body p-4">

            <?php if (count($kejadian) === 0): ?>
                <div class="text-center text-muted py-5">
                    Belum ada kejadian tercatat
                </div>
            <?php else: ?>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Jenis</th>
                            <th>Dampak</th>
                            <th>Status</th>
                            <th>Waktu</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kejadian as $i => $k): ?>
                        <tr class="row-item">
                            <td><?= $i + 1 ?></td>
                            <td><?= ucfirst($k['jenis']) ?></td>
                            <td>
                                <?php
                                    $color = match ($k['dampak']) {
                                        'besar' => 'danger',
                                        'sedang' => 'warning',
                                        default => 'success'
                                    };
                                ?>
                                <span class="badge bg-<?= $color ?>">
                                    <?= ucfirst($k['dampak']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?= ucfirst($k['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?= date('d M Y H:i', strtotime($k['created_at'])) ?>
                            </td>
                            <td class="text-end">

                                <a href="detail.php?id=<?= $k['id'] ?>"
                                   class="btn btn-outline-dark btn-sm action-btn">
                                    Detail
                                </a>

                                <?php if ($role === 'admin'): ?>
                                    <a href="../api/route.php?action=arsip_kejadian&id=<?= $k['id'] ?>"
                                       class="btn btn-outline-danger btn-sm action-btn"
                                       onclick="return confirm('Arsipkan kejadian ini?')">
                                        Arsip
                                    </a>
                                <?php endif; ?>

                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php endif; ?>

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

    gsap.from("#tableCard", {
        duration: 0.8,
        y: 30,
        opacity: 0,
        delay: 0.2,
        ease: "power3.out"
    });

    gsap.from(".row-item", {
        duration: 0.6,
        opacity: 0,
        y: 10,
        stagger: 0.05,
        delay: 0.4,
        ease: "power2.out"
    });
</script>

</body>
</html>
