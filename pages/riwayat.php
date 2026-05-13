<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once '../config/koneksi.php';

$user_id = $_SESSION['user_id'];
$result  = mysqli_query($conn,
    "SELECT p.id, l.nama as lab_nama, p.tanggal, TIME_FORMAT(p.jam,'%H:%i') as jam
     FROM peminjaman p JOIN laboratorium l ON p.lab_id=l.id
     WHERE p.user_id=$user_id ORDER BY p.tanggal DESC, p.jam DESC"
);

$pesan = "";
if (isset($_GET['tambah'])) $pesan = "Peminjaman berhasil ditambahkan.";
if (isset($_GET['edit']))   $pesan = "Peminjaman berhasil diubah.";
if (isset($_GET['hapus']))  $pesan = "Peminjaman berhasil dihapus.";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat - LabWeb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar-labweb d-flex align-items-center justify-content-between">
    <a href="../index.php" class="logo-box">C</a>
    <div class="d-flex gap-3 align-items-center">
        <a href="../index.php"  class="nav-link-item">Home</a>
        <a href="riwayat.php"   class="nav-link-item active">Riwayat</a>
        <a href="logout.php"    class="nav-link-item">Logout</a>
    </div>
</nav>

<div class="page-container">

    <div class="page-title">Cek riwayat peminjamanmu disini</div>

    <?php if ($pesan): ?>
        <div class="alert-success text-center mb-3"><?= $pesan ?></div>
    <?php endif; ?>

    <div class="table-wrap">
        <?php if (mysqli_num_rows($result) == 0): ?>
            <div class="empty-state">Belum ada riwayat peminjaman.</div>
        <?php else: ?>
            <table class="table-labweb">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Laboratorium</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= str_pad($no, 2, '0', STR_PAD_LEFT) ?></td>
                            <td><?= htmlspecialchars($row['lab_nama']) ?></td>
                            <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?> <?= $row['jam'] ?></td>
                        </tr>
                    <?php $no++; endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
