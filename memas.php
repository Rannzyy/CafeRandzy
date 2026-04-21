<?php 
include_once("koneksi.php");

// Tangkap input filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$min = isset($_GET['min']) ? $_GET['min'] : '';
$max = isset($_GET['max']) ? $_GET['max'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

// Simpan parameter filter saat ini
$filter_params = [
    'search' => $search,
    'min' => $min,
    'max' => $max,
    'sort' => $sort
];
$filter_query = http_build_query($filter_params);

// Query dasar
$query = "SELECT * FROM masakan WHERE 1=1";

// Tambahkan filter nama dengan escape string
if (!empty($search)) {
    $search_safe = mysqli_real_escape_string($koneksi, $search);
    $query .= " AND nama_masakan LIKE '%$search_safe%'";
}

// Tambahkan filter harga
if ($min !== '') {
    $min_safe = (int)$min;
    $query .= " AND harga >= $min_safe";
}
if ($max !== '') {
    $max_safe = (int)$max;
    $query .= " AND harga <= $max_safe";
}

// Tambahkan urutan harga
if ($sort == 'asc') {
    $query .= " ORDER BY harga ASC";
} elseif ($sort == 'desc') {
    $query .= " ORDER BY harga DESC";
} else {
    $query .= " ORDER BY nama_masakan ASC";
}

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Google Fonts & Bootstrap Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" />

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            margin-bottom: 20px;
            background-color: var(--bg-card);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid var(--border-color);
        }

        .card-title {
            font-weight: 600;
            color: var(--primary-color);
        }

        .price {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        .stock-info {
            font-size: 0.85rem;
            margin-bottom: 10px;
        }

        .in-stock {
            color: #28a745;
        }

        .out-of-stock {
            color: #dc3545;
        }

        .low-stock {
            color: #ffc107;
        }

        .btn-order {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            font-weight: 500;
        }

        .btn-order:hover {
            background-color: #e88a8e;
            border-color: #e88a8e;
        }

        .quantity-input {
            width: 50px;
            text-align: center;
            display: inline-block;
            margin-right: 5px;
            background-color: var(--bg-light);
            border: 1px solid var(--border-color);
        }

        .footer {
            background-color: var(--bg-card);
            color: var(--text-dark);
            text-align: center;
            padding: 15px 0;
            margin-top: 30px;
            border-top: 1px solid var(--border-color);
        }

        .menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
            background-color: var(--bg-card);
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .form-control {
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(255, 154, 158, 0.25);
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        @media (max-width: 768px) {
            .card {
                margin-bottom: 15px;
            }
            .menu-header {
                flex-direction: column;
                align-items: flex-start;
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
        <a class="navbar-brand" href="index.php"><i class="bi bi-cup-hot"></i> Cafe Randzy</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link active" href="memas.php"><i class="bi bi-card-list"></i> Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="user.php"><i class="bi bi-person"></i> User</a></li>
                <li class="nav-item"><a class="nav-link" href="transaksi.php"><i class="bi bi-cash"></i> Transaksi</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-clipboard-data"></i> Report
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="report_harian.php"><i class="bi bi-calendar-day"></i> Penjualan Hari Ini</a></li>
                        <li><a class="dropdown-item" href="report_periode.php"><i class="bi bi-calendar-range"></i> Penjualan Periode</a></li>
                        <li><a class="dropdown-item" href="report_favorit.php"><i class="bi bi-bar-chart"></i> Menu Favorit</a></li>
                        <li><a class="dropdown-item" href="report_kasir.php"><i class="bi bi-people"></i> Waiters Terbaik</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container">

    <!-- Form Pencarian -->
    <form method="get" class="form-inline text-center mb-3 d-flex justify-content-center gap-2 flex-wrap">
      <!-- Urutkan Harga -->
      <select name="sort" class="form-control" style="max-width: 200px;">
        <option value="">Urutkan Harga</option>
        <option value="asc" <?= $sort == 'asc' ? 'selected' : '' ?>>Termurah ke Termahal</option>
        <option value="desc" <?= $sort == 'desc' ? 'selected' : '' ?>>Termahal ke Termurah</option>
      </select>

      <input type="text" name="search" placeholder="Cari nama masakan" value="<?= htmlspecialchars($search) ?>" class="form-control" style="max-width: 200px;">
      <input type="number" name="min" placeholder="Harga Min" value="<?= htmlspecialchars($min) ?>" class="form-control" style="max-width: 120px;">
      <input type="number" name="max" placeholder="Harga Max" value="<?= htmlspecialchars($max) ?>" class="form-control" style="max-width: 120px;">

      <button type="submit" class="btn btn-success"><i class="bi bi-search"></i> Cari</button>
      <a href="memas.php" class="btn btn-secondary">Reset</a>
    </form>

    <div class="menu-header">
        <h2 class="mb-0"><i class="bi bi-menu-button-wide"></i> Daftar Menu</h2>
        <div class="d-flex gap-2">
            <a href="cart.php" class="btn btn-outline-primary">
                <i class="bi bi-basket"></i> Keranjang
            </a>
            <a href="addmas.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Menu
            </a>
            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <?php 
        $no = 1;
        while($row = mysqli_fetch_assoc($result)) { 
            $stockClass = ($row['stok'] > 0) ? 'in-stock' : 'out-of-stock';
            $stockText = ($row['stok'] > 0) ? 'Tersedia' : 'Habis';
        ?>
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card h-100">
                <img src="images/<?= htmlspecialchars($row['gambar']); ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama_masakan']); ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($row['nama_masakan']); ?></h5>
                    <p class="price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
                    
                    <div class="stock-info">
                        <span class="<?= $stockClass ?>">
                            <i class="bi bi-box-seam"></i> Stok: <?= $row['stok'] ?>
                            <span class="badge bg-<?= ($row['stok'] > 0) ? 'success' : 'danger' ?>">
                                <?= $stockText ?>
                            </span>
                        </span>
                        <?php if ($row['stok'] > 0 && $row['stok'] < 5): ?>
                            <span class="low-stock d-block mt-1">
                                <i class="bi bi-exclamation-triangle"></i> Stok hampir habis!
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="btn-group btn-group-sm">
                            <a href="editmas.php?id=<?= $row['id_menu']; ?>" class="btn btn-info">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="delmas.php?id=<?= $row['id_menu']; ?>" class="btn btn-danger" onclick="return confirm('Hapus menu ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </div>
                        
                        <?php if ($row['stok'] > 0): ?>
                        <form action="add_cart.php?<?= htmlspecialchars($filter_query) ?>" method="post" class="d-flex align-items-center">
                            <input type="hidden" name="id_menu" value="<?= $row['id_menu'] ?>">
                            <input type="number" name="jumlah" value="1" min="1" max="<?= $row['stok'] ?>" 
                                class="form-control form-control-sm quantity-input">
                            <button type="submit" class="btn btn-order btn-sm ms-2">
                                <i class="bi bi-cart-plus"></i> Pesan
                            </button>
                        </form>
                        <?php else: ?>
                            <span class="badge bg-secondary">Stok Habis</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php 
            $no++;
        } 
        ?>
    </div>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <p class="mb-0">&copy; EST 2025 Cafe Randzy | Ini Halaman Menu Yahhh 🤗</p>
    </div>
</footer>

<?php if (isset($_GET['success'])): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        <?php if ($_GET['success'] == 1): ?>
            Swal.fire({
                title: 'Berhasil!',
                text: 'Menu berhasil ditambahkan ke keranjang.',
                icon: 'success',
                timer: 500,
                showConfirmButton: false
            });
        <?php elseif ($_GET['success'] == 0): ?>
            Swal.fire({
                title: 'Gagal!',
                text: 'Gagal menambahkan ke keranjang.',
                icon: 'error',
                timer: 5000,
                showConfirmButton: false
            });
        <?php endif; ?>
    });
</script>
<?php endif; ?>

</body>
</html>