<?php
session_start();
include_once("koneksi.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Delete transaction (admin only)
if (isset($_GET['hapus']) && $_SESSION['role'] == 'admin') {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pesanan WHERE id_transaksi=$id");
    mysqli_query($koneksi, "DELETE FROM transaksi WHERE id_transaksi=$id");
    header("Location: transaksi.php?msg=deleted");
    exit;
}

// Get filters from GET
$status_filter = '';
if (isset($_GET['filter_status']) && in_array($_GET['filter_status'], ['Lunas', 'Pending', 'Batal'])) {
    $status_filter = $_GET['filter_status'];
}

$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query with filter conditions
$where_clauses = [];

if ($status_filter !== '') {
    $where_clauses[] = "t.status = '" . mysqli_real_escape_string($koneksi, $status_filter) . "'";
}

if ($tgl_mulai !== '') {
    $where_clauses[] = "DATE(t.tanggal) >= '" . mysqli_real_escape_string($koneksi, $tgl_mulai) . "'";
}

if ($tgl_akhir !== '') {
    $where_clauses[] = "DATE(t.tanggal) <= '" . mysqli_real_escape_string($koneksi, $tgl_akhir) . "'";
}

if ($search !== '') {
    $search_safe = mysqli_real_escape_string($koneksi, $search);
    $where_clauses[] = "(t.nama_konsumen LIKE '%$search_safe%' OR u.username LIKE '%$search_safe%')";
}

$where_sql = '';
if (count($where_clauses) > 0) {
    $where_sql = " WHERE " . implode(' AND ', $where_clauses);
}

// Modified query to get transaction list
$query = "
    SELECT 
        t.id_transaksi, t.tanggal, t.nama_konsumen, t.status,
        u.username,
        COALESCE(SUM(p.jumlah), 0) AS total_items,
        COALESCE(SUM(p.subtotal), 0) AS total_harga
    FROM transaksi t
    LEFT JOIN user u ON t.id_user = u.id_user
    LEFT JOIN pesanan p ON t.id_transaksi = p.id_transaksi
    $where_sql
    GROUP BY t.id_transaksi
    ORDER BY t.tanggal DESC
";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Transaksi - Cafe Randzy</title>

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

        .transaksi-header {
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

        .transaksi-header h2 {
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

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-danger {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }

        .btn-action .btn {
            padding: 0.3rem 0.6rem;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .btn-action .btn:hover {
            transform: translateY(-2px);
        }

        .footer {
            background-color: var(--bg-card);
            color: var(--text-dark);
            text-align: center;
            padding: 15px 0;
            margin-top: 30px;
            border-top: 1px solid var(--border-color);
        }

        /* Status Badges */
        .badge-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.85rem;
        }

        .status-lunas {
            background-color: rgba(40, 167, 69, 0.2);
            color: #28a745;
        }

        .status-pending {
            background-color: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }

        .status-batal {
            background-color: rgba(220, 53, 69, 0.2);
            color: #dc3545;
        }

        /* Filter Form */
        .filter-form {
            background-color: var(--bg-card);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .filter-form label {
            font-weight: 500;
            color: var(--primary-color);
            margin-right: 5px;
        }

        .filter-form input, 
        .filter-form select {
            border: 1px solid var(--border-color);
            padding: 5px 10px;
            border-radius: 4px;
            margin-right: 10px;
        }

        .filter-form button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .filter-form button:hover {
            background-color: #e88a8e;
            transform: translateY(-2px);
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
            .transaksi-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .filter-form {
                flex-direction: column;
                gap: 10px;
            }
            
            .filter-form input, 
            .filter-form select {
                width: 100%;
                margin-right: 0;
                margin-bottom: 10px;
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
                <li class="nav-item"><a class="nav-link active" href="transaksi.php"><i class="bi bi-cash"></i> Transaksi</a></li>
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

<!-- Content -->
<div class="container">
    <div class="transaksi-header">
        <h2><i class="bi bi-receipt"></i> Daftar Transaksi</h2>
        <div class="d-flex flex-wrap gap-2">
            <a href="memas.php" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Kembali ke Menu
            </a>
            <?php if ($_SESSION['role'] == 'karyawan'): ?>
                <a href="report_harian.php" class="btn btn-secondary">
                    <i class="bi bi-file-earmark-text"></i> Laporan Harian
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" class="filter-form d-flex flex-wrap align-items-center mb-3">
        <div class="d-flex align-items-center me-3">
            <label for="filter_status" class="me-2">Status:</label>
            <select name="filter_status" id="filter_status" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="Lunas" <?= $status_filter === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                <option value="Pending" <?= $status_filter === 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Batal" <?= $status_filter === 'Batal' ? 'selected' : '' ?>>Batal</option>
            </select>
        </div>

        <div class="d-flex align-items-center me-3">
            <label for="tgl_mulai" class="me-2">Dari:</label>
            <input type="date" id="tgl_mulai" name="tgl_mulai" class="form-control form-control-sm" value="<?= htmlspecialchars($tgl_mulai) ?>">
        </div>

        <div class="d-flex align-items-center me-3">
            <label for="tgl_akhir" class="me-2">Sampai:</label>
            <input type="date" id="tgl_akhir" name="tgl_akhir" class="form-control form-control-sm" value="<?= htmlspecialchars($tgl_akhir) ?>">
        </div>

        <div class="d-flex align-items-center me-3">
            <label for="search" class="me-2">Cari:</label>
            <input type="text" id="search" name="search" placeholder="Nama/Kasir" class="form-control form-control-sm" value="<?= htmlspecialchars($search) ?>">
        </div>

        <button type="submit" class="btn btn-sm me-2"><i class="bi bi-funnel-fill"></i> Filter</button>
        <a href="transaksi.php" class="btn btn-sm btn-secondary"><i class="bi bi-x-circle"></i> Reset</a>
    </form>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-success">Transaksi berhasil dihapus.</div>
    <?php endif; ?>

    <?php if (isset($_GET['nota'])): ?>
        <div class="alert alert-success">
            Transaksi berhasil! 
            <a href="nota.php?id=<?= (int)$_GET['nota'] ?>" class="btn btn-success btn-sm ms-2">
                <i class="bi bi-receipt"></i> Lihat Nota
            </a>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover text-center align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Nama Pemesan</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Item</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id_transaksi']) ?></td>
                            <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                            <td><?= htmlspecialchars($row['nama_konsumen']) ?></td>
                            <td><?= htmlspecialchars($row['username'] ?: '-') ?></td>
                            <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                            <td><?= (int)$row['total_items'] ?></td>
                            <td>
                                <?php if ($_SESSION['role'] == 'karyawan'): ?>
                                    <form method="post" action="ubah_status.php" class="d-inline">
                                        <input type="hidden" name="id_transaksi" value="<?= $row['id_transaksi'] ?>">
                                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                                            <option value="Lunas" <?= $row['status'] == 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                                            <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="Batal" <?= $row['status'] == 'Batal' ? 'selected' : '' ?>>Batal</option>
                                        </select>
                                    </form>
                                <?php else: ?>
                                    <?php $status_class = strtolower($row['status']); ?>
                                    <span class="badge-status status-<?= $status_class ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group btn-action">
                                    <a href="nota.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-success" title="Lihat Nota">
                                        <i class="bi bi-receipt"></i>
                                    </a>
                                    <?php if ($_SESSION['role'] == 'admin'): ?>
                                        <a href="transaksi.php?hapus=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus transaksi?')" title="Hapus Transaksi">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-muted py-4">Belum ada transaksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Footer -->
<footer class="footer">
    <p class="mb-0">&copy; 2025 Cafe Randzy | Manajemen Transaksi</p>
</footer>

</body>
</html>