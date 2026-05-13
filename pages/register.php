<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}
require_once '../config/koneksi.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid";
    } elseif (strlen($username) > 20) {
        $error = "Username tidak boleh lebih dari 20 karakter";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal terdiri dari 6 karakter";
    } else {
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' OR username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Email atau username sudah digunakan";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql  = "INSERT INTO users (email, username, password) VALUES ('$email', '$username', '$hash')";
            if (mysqli_query($conn, $sql)) {
                header("Location: login.php?daftar=1");
                exit;
            } else {
                $error = "Registrasi gagal, coba lagi";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - LabWeb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .illus-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            padding: 16px 10px;
            gap: 8px;
        }
        .illus-brand {
            font-size: 30px;
            font-weight: 900;
            color: #7c3aed;
            letter-spacing: -1px;
            line-height: 1;
        }
        .illus-brand span { color: #a78bfa; }
        .illus-bar {
            width: 36px;
            height: 3px;
            background: linear-gradient(to right, #7c3aed, #c4b5fd);
            border-radius: 2px;
        }
        .illus-sub {
            font-size: 10px;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: #9ca3af;
            text-align: center;
        }
        .illus-dots { display: flex; gap: 5px; margin-top: 6px; }
        .illus-dots span {
            width: 7px; height: 7px;
            border-radius: 50%;
        }
        .illus-dots span:nth-child(1) { background: #7c3aed; }
        .illus-dots span:nth-child(2) { background: #a78bfa; }
        .illus-dots span:nth-child(3) { background: #e9d5ff; }
    </style>
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="row align-items-center g-0">

            <div class="col-5">
                <div class="illus-area">
                    <div class="illus-brand">Lab<span>Web</span></div>
                    <div class="illus-bar"></div>
                    <div class="illus-sub">Booking System</div>
                    <div class="illus-dots">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            </div>

            <div class="col-7">
                <div class="auth-title">REGISTER</div>
                <div class="auth-subtitle">Mulai ajukan peminjaman lab</div>

                <?php if ($error): ?>
                    <div class="alert-error"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-2">
                        <input type="email" name="email" class="form-control"
                               placeholder="email"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="username" class="form-control"
                               placeholder="Username" maxlength="20"
                               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control"
                               placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn-purple mb-2">Buat Akun</button>
                </form>

                <div class="auth-footer">
                    Sudah punya akun? <a href="login.php">Login</a>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
