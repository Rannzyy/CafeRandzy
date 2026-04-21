<?php
session_start();
require 'koneksi.php';

// Cek login dan role
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'karyawan') {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$page = $_GET['page'] ?? '';

$result = mysqli_query($koneksi, "
    SELECT 
        SUM(p.subtotal) AS total_pendapatan,
        COUNT(DISTINCT t.id_transaksi) AS jumlah_transaksi
    FROM transaksi t
    JOIN pesanan p ON t.id_transaksi = p.id_transaksi
    WHERE DATE(t.tanggal) = CURDATE()
");

$data = mysqli_fetch_assoc($result);
$pendapatan_hari_ini = $data['total_pendapatan'] ?? 0;
$jml_transaksi_hari_ini = $data['jumlah_transaksi'] ?? 0;

// Untuk halaman "Waiters Terbaik"
$topWaiters = [];
if ($page === 'waiters_terbaik') {
    $result = mysqli_query($koneksi, "
        SELECT user.username, COUNT(transaksi.id_transaksi) AS jumlah_transaksi
        FROM transaksi
        JOIN user ON transaksi.id_user = user.id_user
        WHERE user.id_level = 2
        GROUP BY user.id_user
        ORDER BY jumlah_transaksi DESC
        LIMIT 3
    ");
    $topWaiters = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Karyawan - Cafe Randzy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #ff9a9e;
            --secondary-color: #fad0c4;
            --accent-color: #ff4757;
            --text-light: #ffffff;
            --text-dark: #333333;
            --bg-light: #f5f7fa;
            --bg-card: #ffffff;
            --border-color: #e0e0e0;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4f0fb 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            padding: 20px;
        }
        
        .dashboard-container {
            background: var(--bg-card);
            border-radius: 20px;
            padding: 30px;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .dashboard-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 10px;
            background: linear-gradient(90deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .welcome-message {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
            position: relative;
        }
        
        .welcome-message::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            margin: 10px 0;
            border-radius: 2px;
        }
        
        .menu {
            display: flex;
            gap: 15px;
        }
        
        .menu a {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            color: var(--text-dark);
            background: rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .menu a:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 154, 158, 0.3);
        }
        
        .menu a.logout {
            background: rgba(255, 71, 87, 0.1);
            color: var(--accent-color);
        }
        
        .menu a.logout:hover {
            background: var(--accent-color);
            color: white;
            box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3);
        }
        
        .content {
            padding: 30px;
            background: var(--bg-card);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            min-height: 400px;
        }
        
        .content-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 25px;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .card-stats {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-color);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .card-stats:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 10px 0;
        }
        
        .stat-label {
            font-size: 1rem;
            color: #666;
        }
        
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 0 0 1px var(--border-color);
        }
        
        th {
            background-color: var(--primary-color);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            background-color: white;
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        tr:hover td {
            background-color: rgba(255, 154, 158, 0.05);
        }
        
        .no-data {
            text-align: center;
            padding: 30px;
            color: #999;
            font-style: italic;
        }
        
        .badge-rank {
            display: inline-block;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            text-align: center;
            line-height: 30px;
            font-weight: bold;
            margin-right: 10px;
        }
        
        .home-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 300px;
            text-align: center;
        }
        
        .home-icon {
            font-size: 4rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        .home-text {
            font-size: 1.2rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .motivasi-text {
            font-style: italic;
            color: var(--primary-color);
            margin: 20px 0;
            font-weight: 500;
        }
        
        .cafe-decoration {
            position: absolute;
            opacity: 0.1;
            z-index: 0;
        }
        
        .coffee-cup {
            top: 20px;
            right: 20px;
            font-size: 100px;
            color: var(--primary-color);
        }
        
        .coffee-beans {
            bottom: 20px;
            left: 20px;
            font-size: 80px;
            color: var(--secondary-color);
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        @media (max-width: 768px) {
            .menu {
                flex-direction: column;
                gap: 10px;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .welcome-message {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <!-- Dekorasi cafe -->
    <div class="cafe-decoration coffee-cup floating">
        <i class="bi bi-cup-hot"></i>
    </div>
    <div class="cafe-decoration coffee-beans floating" style="animation-delay: 0.5s;">
        <i class="bi bi-cup-straw"></i>
    </div>
    
    <!-- Header -->
    <div class="header">
        <div class="welcome-message">Selamat datang, <?= htmlspecialchars($username) ?>!</div>
        
        <!-- Navigasi Menu -->
        <div class="menu">
            <a href="karyawan_dashboard.php"><i class="bi bi-house-door"></i> Home</a>
            <a href="index.php"><i class="bi bi-menu-button"></i> Menu</a>
            <a href="?page=pendapatan_hari_ini"><i class="bi bi-coin"></i> Pendapatan</a>
            <a href="?page=waiters_terbaik"><i class="bi bi-trophy"></i> Waiters Terbaik</a>
            <a href="logout.php" class="logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="content">
        <?php if ($page === 'pendapatan_hari_ini'): ?>
            <h3 class="content-title"><i class="bi bi-coin"></i> Pendapatan Hari Ini</h3>
            <div class="row">
                <div class="col-md-6">
                    <div class="card-stats">
                        <div class="stat-label">Total Pendapatan</div>
                        <div class="stat-value">Rp <?= number_format($pendapatan_hari_ini, 0, ',', '.') ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-stats">
                        <div class="stat-label">Jumlah Transaksi</div>
                        <div class="stat-value"><?= $jml_transaksi_hari_ini ?></div>
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'waiters_terbaik'): ?>
            <h3 class="content-title"><i class="bi bi-trophy"></i> Waiters Terbaik</h3>
            <?php if (count($topWaiters) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Peringkat</th>
                                <th>Nama Kasir</th>
                                <th>Total Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topWaiters as $i => $waiter): ?>
                                <tr>
                                    <td><span class="badge-rank"><?= $i + 1 ?></span></td>
                                    <td><?= htmlspecialchars($waiter['username']) ?></td>
                                    <td><?= $waiter['jumlah_transaksi'] ?> transaksi</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <i class="bi bi-exclamation-circle" style="font-size: 2rem;"></i>
                    <p>Belum ada data waiters terbaik</p>
                </div>
            <?php endif; ?>

        <?php elseif ($page === '' || $page === 'home'): ?>
            <div class="home-content">
                <div class="home-icon">
                    <i class="bi bi-cup-hot"></i>
                </div>
                <p id="motivasiKasir" class="motivasi-text"></p>
                <script>
                    const motivasiList = [
                        "Tetap semangat, senyum pelanggan adalah keberhasilanmu!",
                        "Setiap transaksi adalah langkah menuju sukses!",
                        "Kerja keras hari ini, hasil manis nanti!",
                        "Jadilah kasir yang penuh energi dan senyum!",
                        "Pekerjaan hebat dimulai dari niat yang baik!",
                        "Fokus dan konsisten, kamu luar biasa!",
                        "Pelayanan terbaik datang dari hati yang tulus!",
                        "Capai target dengan kerja cerdas dan ceria!",
                        "Hindari stres, nikmati proses!",
                        "Teruslah belajar dan berkembang setiap hari!"
                    ];

                    let index = 0;
                    const motivasiEl = document.getElementById('motivasiKasir');

                    function tampilkanMotivasi() {
                        motivasiEl.textContent = motivasiList[index];
                        index = (index + 1) % motivasiList.length;
                    }

                    tampilkanMotivasi();
                    setInterval(tampilkanMotivasi, 7000);
                </script>

                <h3>Dashboard Karyawan Cafe Randzy</h3>
                <p class="home-text">Selamat bekerja! Gunakan menu di atas untuk mengakses berbagai fitur dan informasi terkait pekerjaan Anda.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>