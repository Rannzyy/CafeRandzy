<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

// Pendapatan Hari Ini
$pendapatan_today_query = mysqli_query($koneksi, "
    SELECT SUM(p.subtotal) AS total
    FROM transaksi t
    JOIN pesanan p ON t.id_transaksi = p.id_transaksi
    WHERE DATE(t.tanggal) = CURDATE()
    AND t.status NOT IN ('batal', 'pending')
");
$data_pendapatan_today = mysqli_fetch_assoc($pendapatan_today_query);
$pendapatan_hari_ini = $data_pendapatan_today['total'] ?? 0;

// Total Pendapatan
$total_pendapatan_query = mysqli_query($koneksi, "
    SELECT SUM(p.subtotal) AS total
    FROM pesanan p
    JOIN transaksi t ON p.id_transaksi = t.id_transaksi
    WHERE t.status NOT IN ('batal', 'pending')
");
$data_total_pendapatan = mysqli_fetch_assoc($total_pendapatan_query);
$total_pendapatan = $data_total_pendapatan['total'] ?? 0;

// Data Karyawan Terbaik
$kasir_result = mysqli_query($koneksi, "
    SELECT user.username, COUNT(transaksi.id_transaksi) AS jumlah_transaksi 
    FROM transaksi 
    JOIN user ON transaksi.id_user = user.id_user
    WHERE user.id_level = 2
    GROUP BY user.id_user
    ORDER BY jumlah_transaksi DESC
    LIMIT 3
");

// Data Menu Favorit
$menuFavorit = mysqli_query($koneksi, 
    "SELECT masakan.nama_masakan, masakan.gambar, SUM(pesanan.jumlah) AS total_terjual 
     FROM pesanan 
     JOIN masakan ON pesanan.id_menu = masakan.id_menu 
     GROUP BY pesanan.id_menu 
     ORDER BY total_terjual DESC 
     LIMIT 3"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Cafe Randzy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap, Icons & Chart.js -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .collapse-section {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .btn-collapse {
            width: 100%;
            text-align: left;
            background: white;
            color: var(--text-dark);
            border: 1px solid var(--border-color);
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn-collapse:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        .btn-collapse:after {
            content: '\F282';
            font-family: 'bootstrap-icons';
            transition: all 0.3s ease;
        }
        
        .btn-collapse[aria-expanded="true"]:after {
            transform: rotate(180deg);
        }
        
        .list-group-item {
            background: white;
            border: 1px solid var(--border-color);
            color: var(--text-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .list-group-item:hover {
            background: rgba(255, 154, 158, 0.05);
        }
        
        .badge-primary {
            background-color: var(--primary-color);
        }
        
        .badge-warning {
            background-color: #f8b400;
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
        <div class="welcome-message">Dashboard Admin</div>
        
        <!-- Navigasi Menu -->
        <div class="menu">
            <a href="index.php"><i class="bi bi-house-door"></i> Home</a>
            <a href="logout.php" class="logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="content">
        <h5 class="mb-4">Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong> (Admin)</h5>
        
        <!-- Statistik Pendapatan -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card-stats">
                    <div class="stat-label"><i class="bi bi-coin me-2"></i>Pendapatan Hari Ini</div>
                    <div class="stat-value">Rp <?= number_format($pendapatan_hari_ini, 0, ',', '.') ?></div>
                    <div class="stat-label">Total transaksi hari ini</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-stats">
                    <div class="stat-label"><i class="bi bi-cash-stack me-2"></i>Total Pendapatan</div>
                    <div class="stat-value">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
                    <div class="stat-label">Akumulasi semua transaksi</div>
                </div>
            </div>
        </div>
        
        <!-- Statistik Lainnya -->
        <div class="row g-4 mt-2">
            <div class="col-md-6">
                <div class="collapse-section">
                    <button class="btn-collapse" type="button" data-bs-toggle="collapse" data-bs-target="#karyawanTerbaik">
                        <i class="bi bi-trophy me-2"></i> Karyawan Terbaik
                    </button>
                    <div class="collapse mt-3" id="karyawanTerbaik">
                        <ul class="list-group">
                            <?php if (mysqli_num_rows($kasir_result) > 0): ?>
                                <?php $i = 1; while ($kasir = mysqli_fetch_assoc($kasir_result)): ?>
                                    <li class="list-group-item">
                                        <span><span class="badge-rank"><?= $i++ ?></span> <?= htmlspecialchars($kasir['username']) ?></span>
                                        <span class="badge bg-primary rounded-pill"><?= $kasir['jumlah_transaksi'] ?> transaksi</span>
                                    </li>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <li class="list-group-item">Belum ada data</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="collapse-section">
                    <button class="btn-collapse" type="button" data-bs-toggle="collapse" data-bs-target="#menuFavorit">
                        <i class="bi bi-egg-fried me-2"></i> Menu Favorit
                    </button>
                    <div class="collapse mt-3" id="menuFavorit">
                        <ul class="list-group">
                            <?php if (mysqli_num_rows($menuFavorit) > 0): ?>
                                <?php while ($menu = mysqli_fetch_assoc($menuFavorit)): ?>
                                    <li class="list-group-item">
                                        <span><?= htmlspecialchars($menu['nama_masakan']) ?></span>
                                        <span class="badge bg-warning rounded-pill"><?= $menu['total_terjual'] ?> terjual</span>
                                    </li>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <li class="list-group-item">Belum ada data</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>