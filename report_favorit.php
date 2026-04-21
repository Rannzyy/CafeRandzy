<?php 
session_start();
include_once("koneksi.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$query = "SELECT masakan.nama_masakan, masakan.gambar, masakan.harga, SUM(pesanan.jumlah) AS total_terjual 
          FROM pesanan 
          JOIN masakan ON pesanan.id_menu = masakan.id_menu 
          GROUP BY pesanan.id_menu 
          ORDER BY total_terjual DESC 
          LIMIT 3";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menu Favorit - Cafe Randzy</title>
    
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

        .card-menu {
            background-color: var(--bg-card);
            border-radius: 12px;
            overflow: hidden;
            border: none;
            transition: all 0.3s ease;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .card-menu:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .menu-img {
            height: 220px;
            object-fit: cover;
            width: 100%;
            border-bottom: 1px solid var(--border-color);
        }

        .rank-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            z-index: 2;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .rank-1 {
            background: linear-gradient(135deg, gold, #ffd700);
            color: #000;
        }

        .rank-2 {
            background: linear-gradient(135deg, silver, #c0c0c0);
            color: #000;
        }

        .rank-3 {
            background: linear-gradient(135deg, #cd7f32, #b87333);
            color: #000;
        }

        .menu-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: var(--primary-color);
        }

        .sold-count {
            font-size: 1.1rem;
            color: var(--accent-color);
            font-weight: bold;
        }

        .price-tag {
            background-color: rgba(255, 154, 158, 0.2);
            color: var(--primary-color);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.95rem;
            font-weight: 500;
            border: 1px solid rgba(255, 154, 158, 0.3);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: #e88a8e;
            border-color: #e88a8e;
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

        .text-success {
            color: var(--accent-color) !important;
        }

        .empty-state {
            text-align: center;
            padding: 60px 0;
            background-color: var(--bg-card);
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            opacity: 0.7;
        }

        .empty-state h4 {
            color: var(--text-dark);
            font-weight: 500;
        }

        .empty-state p {
            color: var(--text-dark);
            opacity: 0.7;
        }

        /* Floating animation */
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        /* Cafe Decorations */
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

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .menu-img {
                height: 180px;
            }
            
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
        <a class="navbar-brand" href="index.php"><i class="bi bi-cup-hot floating"></i> Cafe Randzy</a>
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
                        <li><a class="dropdown-item" href="report_harian.php"><i class="bi bi-calendar-day"></i> Penjualan Hari Ini</a></li>
                        <li><a class="dropdown-item" href="report_periode.php"><i class="bi bi-calendar-range"></i> Penjualan Periode</a></li>
                        <li><a class="dropdown-item active" href="report_favorit.php"><i class="bi bi-bar-chart"></i> Menu Favorit</a></li>
                        <li><a class="dropdown-item" href="report_kasir.php"><i class="bi bi-people"></i> Waiters Terbaik</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Container Menu Favorit -->
<div class="container">
    <div class="report-header">
        <h2><i class="bi bi-trophy-fill"></i> Top 3 Menu Favorit</h2>
        <div class="d-flex flex-wrap gap-2">
            <a href="index.php" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="row g-4 mb-5">
            <?php 
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)): 
                $rank_class = "rank-".$no;
            ?>
            <div class="col-md-4">
                <div class="card card-menu">
                    <div class="position-relative">
                        <img src="<?= file_exists('images/' . $row['gambar']) ? 'images/' . htmlspecialchars($row['gambar']) : 'https://via.placeholder.com/300x200?text=Menu' ?>"
                             class="menu-img" 
                             alt="<?= htmlspecialchars($row['nama_masakan']) ?>">
                        <div class="rank-badge <?= $rank_class ?>">#<?= $no ?></div>
                    </div>
                    <div class="card-body">
                        <h3 class="menu-title"><?= htmlspecialchars($row['nama_masakan']) ?></h3>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="price-tag">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                            <span class="sold-count"><?= $row['total_terjual'] ?> Terjual</span>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
            $no++;
            endwhile; 
            ?>
        </div>

        <!-- Tabel untuk tampilan detail -->
        <div class="mt-5">
            <h4 class="mb-4"><i class="bi bi-list-ul"></i> Detail Penjualan</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th><i class="bi bi-award"></i> Rank</th>
                            <th><i class="bi bi-menu-button-wide"></i> Menu</th>
                            <th><i class="bi bi-tag"></i> Harga</th>
                            <th><i class="bi bi-cart-check"></i> Total Terjual</th>
                            <th><i class="bi bi-cash-stack"></i> Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        mysqli_data_seek($result, 0);
                        $no = 1;
                        $grand_total = 0;
                        while ($row = mysqli_fetch_assoc($result)): 
                            $total_pendapatan = $row['harga'] * $row['total_terjual'];
                            $grand_total += $total_pendapatan;
                        ?>
                        <tr>
                            <td class="fw-bold">#<?= $no ?></td>
                            <td><?= htmlspecialchars($row['nama_masakan']) ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td><?= $row['total_terjual'] ?></td>
                            <td class="text-success fw-bold">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></td>
                        </tr>
                        <?php 
                        $no++;
                        endwhile; 
                        ?>
                        <tr class="fw-bold">
                            <td colspan="3" class="text-end">Total Keseluruhan:</td>
                            <td></td>
                            <td class="text-success">Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-emoji-frown"></i>
            <h4>Belum ada data menu favorit</h4>
            <p>Data akan muncul setelah ada beberapa transaksi</p>
        </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="footer">
    <p class="mb-0">&copy; 2025 Cafe Randzy | Messi & Ronaldo Pernah Kesini 🤗 Masak Kamu Belum? 🫣</p>
</footer>

</body>
</html>