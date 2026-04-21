<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$nama_pemesan = $_SESSION['nama_pemesan'] ?? '';

include_once("koneksi.php");

$karyawanQuery = mysqli_query($koneksi, "SELECT id_user, username, nama_user FROM user WHERE id_level = 2");

if (isset($_POST['hapus'])) {
    $hid = $_POST['hapus_id'];
    unset($_SESSION['cart'][$hid]);
    header("Location: cart.php");
    exit;
}

if (isset($_POST['update_cart'])) {
    $uid = $_POST['update_id'];
    $jumlah = intval($_POST['update_jumlah']);
    if ($jumlah < 1) $jumlah = 1;

    $q = mysqli_query($koneksi, "SELECT stok FROM masakan WHERE id_menu='$uid'");
    $stok = mysqli_fetch_row($q)[0];
    if ($jumlah > $stok) $jumlah = $stok;

    $_SESSION['cart'][$uid]['jumlah'] = $jumlah;
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Keranjang Pesanan - Cafe Randzy</title>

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

        .cart-header {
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

        .cart-header h2 {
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

        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
        }

        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }

        .quantity-input {
            width: 60px;
            text-align: center;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 5px;
        }

        .empty-cart {
            background-color: var(--bg-card);
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            margin: 30px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .empty-cart i {
            font-size: 70px;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }

        .empty-cart h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .empty-cart p {
            color: var(--text-dark);
            margin-bottom: 20px;
        }

        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .card-header {
            background-color: var(--primary-color) !important;
            color: white !important;
            border-bottom: none;
        }

        .form-control, .form-select {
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
            .cart-header {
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
    <div class="cart-header">
        <h2><i class="bi bi-basket"></i> Keranjang Pesanan</h2>
        <div class="d-flex flex-wrap gap-2">
            <a href="memas.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Menu</a>
            <a href="transaksi.php" class="btn btn-secondary"><i class="bi bi-cash"></i> Laporan/Transaksi</a>
        </div>
    </div>

    <?php if (empty($cart)) : ?>
        <div class="empty-cart">
            <i class="bi bi-basket"></i>
            <h3>Keranjang Kosong</h3>
            <p>Belum ada item di keranjang Anda. Silakan tambahkan menu terlebih dahulu.</p>
            <a href="memas.php" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Kembali ke Menu</a>
        </div>
    <?php else : ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $grand = 0;
                foreach ($cart as $id => $item) :
                    $sub = $item['harga'] * $item['jumlah'];
                    $grand += $sub;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nama_masakan']) ?></td>
                        <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td>
                            <form method="post" action="cart.php" class="d-flex align-items-center gap-2">
                                <input type="hidden" name="update_id" value="<?= htmlspecialchars($id) ?>">
                                <input type="number" name="update_jumlah" value="<?= htmlspecialchars($item['jumlah']) ?>" min="1" 
                                       class="form-control quantity-input">
                                <button type="submit" name="update_cart" class="btn btn-warning btn-sm">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </form>
                        </td>
                        <td>Rp <?= number_format($sub, 0, ',', '.') ?></td>
                        <td>
                            <form method="post" action="cart.php" class="d-inline">
                                <input type="hidden" name="hapus_id" value="<?= htmlspecialchars($id) ?>">
                                <button type="submit" name="hapus" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr style="background-color: rgba(255, 154, 158, 0.2);">
                    <td colspan="3" class="text-end fw-bold">Total</td>
                    <td colspan="2" class="fw-bold">Rp <?= number_format($grand, 0, ',', '.') ?></td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-credit-card"></i> Informasi Pemesanan</h5>
            </div>
            <div class="card-body">
                <form method="post" action="checkout.php">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Pemesan</label>
                            <input type="text" class="form-control" name="nama_pemesan"
                                   value="<?= htmlspecialchars($nama_pemesan) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Waiter</label>
                            <select name="id_user" class="form-select" required>
                                <option value="">-- Pilih Waiter --</option>
                                <?php
                                // Reset pointer hasil query sebelum digunakan kembali
                                mysqli_data_seek($karyawanQuery, 0);
                                
                                if(mysqli_num_rows($karyawanQuery) > 0) {
                                    while ($user = mysqli_fetch_assoc($karyawanQuery)) { ?>
                                        <option value="<?= htmlspecialchars($user['id_user']) ?>">
                                            <?= htmlspecialchars($user['nama_user'] . ' (' . $user['username'] . ')') ?>
                                        </option>
                                    <?php }
                                } else { ?>
                                    <option value="" disabled>Tidak ada waiter tersedia</option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-control" name="tanggal_checkout" 
                                   min="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status Pembayaran</label>
                            <select name="status" class="form-select">
                                <option value="Lunas">Lunas</option>
                                <option value="Pending">Pending</option>
                                <option value="Batal">Batal</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check-circle"></i> Checkout
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="footer">
    <p class="mb-0">&copy; 2025 Cafe Randzy | Keranjang Pesanan Anda 🤗</p>
</footer>

</body>
</html>