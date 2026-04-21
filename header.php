<?php
// Cek apakah sesi sudah dimulai, jika belum, mulai sesi
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Memulai sesi jika belum dimulai
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        nav {
            background-color: #333;
            overflow: hidden;
        }
        nav a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }
        nav a:hover {
            background-color: #ddd;
            color: black;
        }
        .logout {
            float: right;
        }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">Home</a>
        <?php if ($_SESSION['role'] == 'admin'): ?>
            <a href="admin_dashboard.php">Dashboard Admin</a>
            <a href="orders_admin.php">Pesanan</a>
            <a href="users_admin.php">Pengguna</a>
        <?php elseif ($_SESSION['role'] == 'karyawan'): ?>
            <a href="karyawan_dashboard.php">Dashboard Karyawan</a>
            <a href="orders_karyawan.php">Pesanan</a>
        <?php elseif ($_SESSION['role'] == 'pelanggan'): ?>
            <a href="pelanggan_dashboard.php">Dashboard Pelanggan</a>
            <a href="pesanan_saya.php">Pesanan Saya</a>
        <?php endif; ?>
        <a class="logout" href="logout.php">Logout</a>
    </nav>

</body>
</html>
