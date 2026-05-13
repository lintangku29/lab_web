<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once '../config/koneksi.php';

$user_id = $_SESSION['user_id'];
$id      = intval($_GET['id'] ?? 0);
if ($id == 0) { header("Location: riwayat.php"); exit; }

$result = mysqli_query($conn,
    "SELECT p.*, l.nama as lab_nama, TIME_FORMAT(p.jam,'%H:%i') as jam_fmt
     FROM peminjaman p JOIN laboratorium l ON p.lab_id=l.id
     WHERE p.id=$id AND p.user_id=$user_id"
);
if (mysqli_num_rows($result) == 0) { header("Location: riwayat.php"); exit; }
$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hapus'])) {
    mysqli_query($conn, "DELETE FROM peminjaman WHERE id=$id AND user_id=$user_id");
    header("Location: riwayat.php?hapus=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hapus Peminjaman - LabWeb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar-labweb d-flex align-items-center justify-content-between">
    <a href="../index.php" class="logo-box">C</a>
    <div class="d-flex gap-3 align-items-center">
        <a href="../index.php"  class="nav-link-item">Home</a>
        <a href="riwayat.php"   class="nav-link-item">Riwayat</a>
        <a href="logout.php"    class="nav-link-item">Logout</a>
    </div>
</nav>

<div class="page-container">
    <div class="delete-card">
        <h5>Hapus Peminjaman</h5>
        <p>Data berikut akan dihapus dan tidak dapat dikembalikan.</p>

        <div class="delete-info">
            <div class="info-label">Laboratorium</div>
            <div class="info-value"><?= htmlspecialchars($data['lab_nama']) ?></div>
            <div class="info-label">Tanggal</div>
            <div class="info-value"><?= date('d/m/Y', strtotime($data['tanggal'])) ?></div>
            <div class="info-label">Jam</div>
            <div class="info-value"><?= $data['jam_fmt'] ?> WIB</div>
        </div>

        <form method="POST">
            <div class="d-flex gap-2">
                <a href="riwayat.php" class="btn-batal">BATAL</a>
                <button type="submit" name="hapus" value="1" class="btn-hapus-confirm">HAPUS</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
