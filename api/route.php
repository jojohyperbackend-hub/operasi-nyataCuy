<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['role'])) {
    die('Akses ditolak. Silakan login.');
}

$role   = $_SESSION['role']; // admin | user
$action = $_GET['action'] ?? '';

/*
|--------------------------------------------------------------------------
| HELPER ROLE CHECK
|--------------------------------------------------------------------------
*/
function isAdmin($role)
{
    return $role === 'admin';
}

/*
|--------------------------------------------------------------------------
| ROUTING ACTION
|--------------------------------------------------------------------------
*/
switch ($action) {

    // ======================================================
    // CREATE KEJADIAN
    // ======================================================
    case 'tambah_kejadian':

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die('Metode tidak valid');
        }

        $jenis   = $_POST['jenis'] ?? '';
        $dampak  = $_POST['dampak'] ?? '';
        $aksi    = $_POST['aksi'] ?? '';
        $catatan = $_POST['catatan'] ?? '';

        $stmt = $conn->prepare("
            INSERT INTO kejadian 
            (jenis, dampak, aksi_awal, catatan, status, created_at)
            VALUES (?, ?, ?, ?, 'baru', NOW())
        ");
        $stmt->execute([$jenis, $dampak, $aksi, $catatan]);

        header('Location: ../kejadian/daftar.php');
        exit;


    // ======================================================
    // EVOLUSI KEJADIAN (HASIL + PELAJARAN)
    // ======================================================
    case 'lanjut_kejadian':

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die('Metode tidak valid');
        }

        $id        = $_POST['id'] ?? 0;
        $hasil     = $_POST['hasil'] ?? '';
        $pelajaran = $_POST['pelajaran'] ?? '';
        $status    = $_POST['status'] ?? 'selesai';

        $stmt = $conn->prepare("
            UPDATE kejadian 
            SET hasil_akhir = ?, pelajaran = ?, status = ?, updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$hasil, $pelajaran, $status, $id]);

        header('Location: ../kejadian/detail.php?id=' . $id);
        exit;

    case 'arsip_kejadian':

        if (!isAdmin($role)) {
            die('Akses admin saja');
        }

        $id = $_GET['id'] ?? 0;

        $stmt = $conn->prepare("
            UPDATE kejadian 
            SET status = 'arsip', updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$id]);

        header('Location: ../kejadian/daftar.php');
        exit;

    case 'edit_kejadian':

        if (!isAdmin($role)) {
            die('Akses admin saja');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die('Metode tidak valid');
        }

        $id      = $_POST['id'];
        $jenis   = $_POST['jenis'];
        $dampak  = $_POST['dampak'];
        $aksi    = $_POST['aksi'];
        $catatan = $_POST['catatan'];

        $stmt = $conn->prepare("
            UPDATE kejadian 
            SET jenis = ?, dampak = ?, aksi_awal = ?, catatan = ?, updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$jenis, $dampak, $aksi, $catatan, $id]);

        header('Location: ../kejadian/detail.php?id=' . $id);
        exit;

    case 'hapus_kejadian':

        if (!isAdmin($role)) {
            die('Akses admin saja');
        }

        $id = $_GET['id'] ?? 0;

        $stmt = $conn->prepare("DELETE FROM kejadian WHERE id = ?");
        $stmt->execute([$id]);

        header('Location: ../kejadian/daftar.php');
        exit;

    default:
        die('Action tidak dikenal');
}
