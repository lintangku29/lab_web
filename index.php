<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: pages/login.php");
    exit;
}
require_once 'config/koneksi.php';

$user_id   = $_SESSION['user_id'];
$today     = date('Y-m-d');
$semua_jam = ['08:00', '10:30', '13:00', '15:30'];

$search     = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_jam = isset($_GET['jam'])    ? trim($_GET['jam'])    : '';

$sql_lab = "SELECT * FROM laboratorium";
if ($search != '') {
    $sql_lab .= " WHERE nama LIKE '%$search%'";
}
$sql_lab .= " ORDER BY nama";
$result_lab = mysqli_query($conn, $sql_lab);

$lab_tersedia = [];
while ($lab = mysqli_fetch_assoc($result_lab)) {
    $r = mysqli_query($conn, "SELECT TIME_FORMAT(jam, '%H:%i') as jam FROM peminjaman WHERE lab_id={$lab['id']} AND tanggal='$today'");
    $sudah = [];
    while ($row = mysqli_fetch_assoc($r)) $sudah[] = $row['jam'];

    $bebas = array_values(array_diff($semua_jam, $sudah));
    if ($filter_jam != '' && !in_array($filter_jam, $bebas)) continue;
    if (count($bebas) > 0) {
        $lab['bebas'] = $bebas;
        $lab_tersedia[] = $lab;
    }
}

$result_recent = mysqli_query($conn,
    "SELECT p.*, l.nama as lab_nama, TIME_FORMAT(p.jam,'%H:%i') as jam_fmt
     FROM peminjaman p JOIN laboratorium l ON p.lab_id=l.id
     WHERE p.user_id=$user_id ORDER BY p.created_at DESC LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home - LabWeb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar-labweb d-flex align-items-center justify-content-between">
    <a href="index.php" class="logo-box">C</a>
    <div class="d-flex gap-3 align-items-center">
        <a href="index.php"        class="nav-link-item active">Home</a>
        <a href="pages/riwayat.php" class="nav-link-item">Riwayat</a>
        <a href="pages/logout.php"  class="nav-link-item">Logout</a>
    </div>
</nav>

<div class="page-container">

    <form method="GET" class="search-wrap">
        <input type="text" name="search" class="search-input"
               placeholder="Cari laboratorium"
               value="<?= htmlspecialchars($search) ?>">
        <button type="button" class="btn-filter" onclick="bukaFilter()">
            <svg width="13" height="13" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2 4h12M4 8h8M6 12h4" stroke="#7c3aed" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            filter
        </button>
        <?php if ($search || $filter_jam): ?>
            <a href="index.php" class="btn-filter">reset</a>
        <?php endif; ?>
        <input type="hidden" name="jam" id="hidden_jam" value="<?= htmlspecialchars($filter_jam) ?>">
    </form>

    <div class="section-title-center">Laboratorium yang tersedia hari ini</div>

    <?php if (count($lab_tersedia) == 0): ?>
        <div class="empty-state mb-4">Tidak ada laboratorium tersedia hari ini.</div>
    <?php else: ?>
        <div class="row g-3 mb-4">
            <?php foreach ($lab_tersedia as $lab): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="lab-card">
                        <div class="lab-card-name">
                            <span class="lab-icon"></span>
                            <?= htmlspecialchars($lab['nama']) ?>
                        </div>
                        <div>
                            <?php foreach ($lab['bebas'] as $slot): ?>
                                <span class="slot-chip"><?= $slot ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="section-title-left">Ajuan pinjaman saat ini</div>

    <?php if (mysqli_num_rows($result_recent) == 0): ?>
        <div class="empty-state">Belum ada peminjaman.</div>
    <?php else: ?>
        <div class="row g-3">
            <?php while ($p = mysqli_fetch_assoc($result_recent)): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="booking-card">
                        <div class="booking-card-name">
                            <span class="lab-icon"></span>
                            <?= htmlspecialchars($p['lab_nama']) ?>
                        </div>
                        <div class="booking-card-date">
                            <?= date('d/m/Y', strtotime($p['tanggal'])) ?>
                            <?= $p['jam_fmt'] ?>
                        </div>
                        <div class="mb-3">
                            <span class="slot-chip"><?= $p['jam_fmt'] ?></span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="pages/hapus.php?id=<?= $p['id'] ?>" class="btn-hapus">HAPUS</a>
                            <a href="pages/edit.php?id=<?= $p['id'] ?>"  class="btn-edit-card">EDIT</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>

<a href="pages/tambah.php" class="fab">+</a>

<div class="modal-overlay" id="modalFilter">
    <div class="modal-box">
        <h6>Filter Waktu</h6>
        <div class="modal-radio-list">
            <label>
                <input type="radio" name="pilih_jam" value=""
                       <?= $filter_jam=='' ? 'checked' : '' ?>> Semua waktu
            </label>
            <?php foreach ($semua_jam as $j): ?>
                <label>
                    <input type="radio" name="pilih_jam" value="<?= $j ?>"
                           <?= $filter_jam==$j ? 'checked' : '' ?>> <?= $j ?> WIB
                </label>
            <?php endforeach; ?>
        </div>
        <div class="d-flex gap-2">
            <button class="btn-batal" onclick="tutupFilter()">Batal</button>
            <button class="btn-ajukan" onclick="terapkan()">Terapkan</button>
        </div>
    </div>
</div>

<script>
function bukaFilter()  { document.getElementById('modalFilter').classList.add('show'); }
function tutupFilter() { document.getElementById('modalFilter').classList.remove('show'); }
function terapkan() {
    var radios = document.querySelectorAll('input[name="pilih_jam"]');
    radios.forEach(function(r) { if (r.checked) document.getElementById('hidden_jam').value = r.value; });
    document.querySelector('form.search-wrap').submit();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
