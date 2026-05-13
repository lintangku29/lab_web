<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once '../config/koneksi.php';

$user_id   = $_SESSION['user_id'];
$semua_jam = ['08:00', '10:30', '13:00', '15:30'];
$error     = "";

$id = intval($_GET['id'] ?? 0);
if ($id == 0) { header("Location: riwayat.php"); exit; }

$result = mysqli_query($conn, "SELECT p.*, TIME_FORMAT(p.jam,'%H:%i') as jam_fmt FROM peminjaman p WHERE p.id=$id AND p.user_id=$user_id");
if (mysqli_num_rows($result) == 0) { header("Location: riwayat.php"); exit; }
$data = mysqli_fetch_assoc($result);

$labs = mysqli_query($conn, "SELECT * FROM laboratorium ORDER BY nama");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lab_id  = $_POST['lab_id'];
    $tanggal = $_POST['tanggal'];
    $jam     = $_POST['jam'] ?? '';

    if (empty($lab_id) || empty($tanggal) || empty($jam)) {
        $error = "Semua field wajib diisi.";
    } elseif (!in_array($jam, $semua_jam)) {
        $error = "Pilih jam yang valid.";
    } else {
        $cek = mysqli_query($conn, "SELECT id FROM peminjaman WHERE lab_id='$lab_id' AND tanggal='$tanggal' AND jam='$jam' AND id!=$id");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Waktu yang dipilih sudah tidak tersedia";
        } else {
            if (mysqli_query($conn, "UPDATE peminjaman SET lab_id='$lab_id',tanggal='$tanggal',jam='$jam' WHERE id=$id AND user_id=$user_id")) {
                header("Location: riwayat.php?edit=1");
                exit;
            } else {
                $error = "Gagal mengupdate data.";
            }
        }
    }
    $data['lab_id']  = $lab_id;
    $data['tanggal'] = $tanggal;
    $data['jam_fmt'] = $jam;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Peminjaman - LabWeb</title>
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
    <div class="form-page-title">Silahkan Masukkan Data</div>

    <?php if ($error): ?>
        <div class="alert-error" style="max-width:480px;margin:0 auto 14px;"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-card">

            <select name="lab_id" required>
                <option value="">Nama Laboratorium</option>
                <?php while ($lab = mysqli_fetch_assoc($labs)): ?>
                    <option value="<?= $lab['id'] ?>"
                        <?= $data['lab_id']==$lab['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($lab['nama']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="date" name="tanggal" class="form-control"
                   value="<?= $data['tanggal'] ?>" required>

            <span class="jam-label">Jam Mulai</span>
            <div class="radio-row">
                <?php foreach ($semua_jam as $j): ?>
                    <label>
                        <input type="radio" name="jam" value="<?= $j ?>"
                               <?= $data['jam_fmt']==$j ? 'checked' : '' ?>>
                        <?= $j ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn-ajukan">UBAH PINJAMAN</button>
                <a href="riwayat.php"  class="btn-batal">BATALKAN</a>
            </div>

        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
