<?php
require 'auth.php';
include_once("koneksi.php");

// Ambil 3 menu favorit berdasarkan total penjualan
$query = "SELECT masakan.nama_masakan, masakan.gambar, SUM(pesanan.jumlah) AS total_terjual 
          FROM pesanan 
          JOIN masakan ON pesanan.id_menu = masakan.id_menu 
          GROUP BY pesanan.id_menu 
          ORDER BY total_terjual DESC 
          LIMIT 3";

$menuFavorit = mysqli_query($koneksi, $query);
if (!$menuFavorit) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cafe Randzy - Terbaik</title>

    <!-- Bootstrap CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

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
            color: var(--text-dark);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Styles */
        .navbar {
            background: var(--bg-card);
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

        /* Hero Section */
        .hero {
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            height: 60vh;
            background: linear-gradient(135deg, rgba(255,154,158,0.1) 0%, rgba(250,208,196,0.1) 100%);
            position: relative;
            overflow: hidden;
            margin-bottom: 50px;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
            opacity: 0;
            animation: fadeIn 1.5s ease-in-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Menu Favorit Section */
        .menu-favorit {
            background: var(--bg-card);
            border-radius: 15px;
            padding: 30px;
            margin: 30px auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
        }

        .menu-favorit h2 {
            color: var(--primary-color);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Card Styles */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .card-img-top {
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .card:hover .card-img-top {
            transform: scale(1.03);
        }

        .card-body {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-title {
            color: var(--text-dark);
            font-weight: 600;
        }

        /* Footer */
        .footer {
            background: var(--bg-card);
            padding: 20px;
            text-align: center;
            margin-top: auto;
            border-top: 1px solid var(--border-color);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .menu-favorit {
                padding: 20px;
            }
            
            .card-img-top {
                height: 200px;
            }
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
        <a class="navbar-brand" href="#"><i class="bi bi-cup-hot"></i> Cafe Randzy</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item"><a class="nav-link" href="memas.php"><i class="bi bi-card-list"></i> Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="user.php"><i class="bi bi-person"></i> User</a></li>
                <li class="nav-item"><a class="nav-link" href="transaksi.php"><i class="bi bi-cash"></i> Transaksi</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-clipboard-data"></i> Report
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="report_harian.php"><i class="bi bi-calendar-day"></i> Penjualan Hari Ini</a></li>
                        <li><a class="dropdown-item" href="report_periode.php"><i class="bi bi-calendar-range"></i> Penjualan Periode</a></li>
                        <li><a class="dropdown-item" href="report_favorit.php"><i class="bi bi-bar-chart"></i> Menu Favorit</a></li>
                        <li><a class="dropdown-item" href="report_kasir.php"><i class="bi bi-people"></i> Waiters Terbaik</a></li>
                    </ul>
                </li>

                <?php
                $dashboard_link = '#';
                if ($_SESSION['role'] == 'admin') $dashboard_link = 'admin_dashboard.php';
                elseif ($_SESSION['role'] == 'karyawan') $dashboard_link = 'karyawan_dashboard.php';
                elseif ($_SESSION['role'] == 'pelanggan') $dashboard_link = 'pelanggan_dashboard.php';
                ?>

                <li class="nav-item">
                    <a class="nav-link" href="<?= $dashboard_link; ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item dropdown ms-3">
                    <a class="nav-link dropdown-toggle text-primary" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['username']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero">
    <div>
        <h1>Welcome to Cafe Randzy</h1>
        <p class="lead">Experience the best coffee and food in town</p>
    </div>
</div>

<!-- Menu Favorit Section -->
<div class="menu-favorit container my-5">
    <h2><i class="bi bi-fire"></i> Menu Favorit Hari Ini</h2>
    <div class="row justify-content-center">
        <?php while ($row = mysqli_fetch_assoc($menuFavorit)) : ?>
            <div class="col-md-4 mb-4 d-flex">
                <div class="card shadow h-100 w-100">
                    <img src="images/<?= htmlspecialchars($row['gambar']); ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama_masakan']); ?>">
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <h5 class="card-title"><?= htmlspecialchars($row['nama_masakan']); ?></h5>
                        <p class="text-muted"><?= $row['total_terjual'] ?> kali dipesan</p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Footer -->
<footer class="footer">
    <p>&copy; 2025 Cafe Randzy | WELLLKKAMMM <i class="bi bi-heart-fill text-danger"></i></p>
</footer>

</body>
</html>