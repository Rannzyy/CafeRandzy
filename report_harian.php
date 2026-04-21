<?php
session_start();
include_once("koneksi.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Query ambil data transaksi hari ini
$query = "
    SELECT 
    t.id_transaksi,
    GROUP_CONCAT(m.nama_masakan SEPARATOR ', ') AS daftar_menu,
    SUM(p.jumlah) AS total_jumlah,
    SUM(p.subtotal) AS total_subtotal,
    t.tanggal,
    u.username AS nama_karyawan
FROM transaksi t
JOIN pesanan p ON t.id_transaksi = p.id_transaksi
JOIN masakan m ON p.id_menu = m.id_menu
JOIN user u ON t.id_user = u.id_user
WHERE DATE(t.tanggal) = CURDATE()
GROUP BY t.id_transaksi
ORDER BY t.tanggal DESC
";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$jml_data = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Penjualan Hari Ini - Cafe Randzy</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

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
            background: var(--bg-light);
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: var(--bg-card) !important;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link {
            color: var(--text-dark);
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-link:hover {
            color: var(--primary-color);
        }

        .nav-link.active {
            color: var(--primary-color);
            font-weight: 600;
        }

        .dropdown-menu {
            border: 1px solid var(--border-color);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .dropdown-item {
            color: var(--text-dark);
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: var(--primary-color);
            color: white;
        }

        .container {
            margin-top: 50px;
            margin-bottom: 50px;
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: var(--bg-card);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            flex-wrap: wrap;
            gap: 15px;
        }

        .report-header h2 {
            margin: 0;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table {
            background-color: var(--bg-card);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .table thead {
            background-color: var(--primary-color);
            color: white;
        }

        .table th {
            border-bottom: none;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(255, 154, 158, 0.1);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: #e88a8e;
            border-color: #e88a8e;
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .footer {
            background-color: var(--bg-card);
            color: var(--text-dark);
            text-align: center;
            padding: 15px 0;
            margin-top: auto;
            border-top: 1px solid var(--border-color);
        }

        .alert-warning {
            background-color: rgba(255, 193, 7, 0.2);
            border-color: rgba(255, 193, 7, 0.3);
            color: #856404;
        }

        .transaction-count {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: var(--primary-color);
            font-weight: 500;
        }

        .total-income {
            font-weight: 600;
            color: var(--primary-color);
        }

        /* Cafe Decoration Elements */
        .cafe-decoration {
            position: absolute;
            opacity: 0.1;
            z-index: 0;
            animation: floating 3s ease-in-out infinite;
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
            animation-delay: 0.5s;
        }

        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        @media (max-width: 768px) {
            .report-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<!-- Cafe Decorations -->
<div class="cafe-decoration coffee-cup">
    <i class="bi bi-cup-hot"></i>
</div>
<div class="cafe-decoration coffee-beans">
    <i class="bi bi-cup-straw"></i>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-cup-hot"></i> Cafe Randzy</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="memas.php"><i class="bi bi-card-list"></i> Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="user.php"><i class="bi bi-person"></i> User</a></li>
                <li class="nav-item"><a class="nav-link" href="transaksi.php"><i class="bi bi-cash"></i> Transaksi</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle active" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-clipboard-data"></i> Report
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item active" href="report_harian.php"><i class="bi bi-calendar-day"></i> Penjualan Hari Ini</a></li>
                        <li><a class="dropdown-item" href="report_periode.php"><i class="bi bi-calendar-range"></i> Penjualan Periode</a></li>
                        <li><a class="dropdown-item" href="report_favorit.php"><i class="bi bi-bar-chart"></i> Menu Favorit</a></li>
                        <li><a class="dropdown-item" href="report_kasir.php"><i class="bi bi-people"></i> Waiters Terbaik</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Content -->
<div class="container">
    <div class="report-header">
        <h2><i class="bi bi-calendar-day"></i> Penjualan Hari Ini (<?= date('d M Y') ?>)</h2>
        <a href="transaksi.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Transaksi</a>
    </div>

    <div class="transaction-count">
        Jumlah transaksi hari ini: <strong><?= $jml_data; ?></strong>
    </div>

    <?php if ($jml_data > 0): ?>
    <div class="table-responsive">
        <table class="table table-hover text-center align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Menu</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Tanggal</th>
                    <th>Karyawan</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $total_pendapatan = 0;
                while ($row = mysqli_fetch_assoc($result)): 
                    $total_pendapatan += $row['total_subtotal'];
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['id_transaksi']); ?></td>
                    <td><?= htmlspecialchars($row['daftar_menu']); ?></td>
                    <td><?= (int)$row['total_jumlah']; ?></td>
                    <td>Rp <?= number_format($row['total_subtotal'], 0, ',', '.'); ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['tanggal'])); ?></td>
                    <td><?= htmlspecialchars($row['nama_karyawan']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total Pendapatan:</th>
                    <th class="total-income">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php else: ?>
        <div class="alert alert-warning" role="alert">
            <i class="bi bi-exclamation-triangle"></i> Data transaksi untuk hari ini belum tersedia.
        </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="footer">
    <p class="mb-0">&copy; 2025 Cafe Randzy | Messi & Ronaldo Pernah Kesini 🤗 Masak Kamu Belum? 🫣</p>
</footer>

</body>
</html>