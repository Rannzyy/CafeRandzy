<?php 
include_once("koneksi.php");

// Cek apakah ID user dikirim melalui URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID User tidak ditemukan.");
}

$id = $_GET['id'];

// Ambil data user berdasarkan ID
$result = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user=$id");
$row = mysqli_fetch_assoc($result);

// Jika user tidak ditemukan
if (!$row) {
    die("User tidak ditemukan.");
}

// Proses update user
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];

    $query = "UPDATE user SET nama_user='$nama', username='$username' WHERE id_user=$id";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('User berhasil diperbarui!'); 
                window.location='user.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui user!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit User - Cafe Randzy</title>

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

        .user-header {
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

        .user-header h2 {
            margin: 0;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card {
            background-color: var(--bg-card);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: none;
        }

        .card-header {
            background-color: var(--primary-color) !important;
            color: white !important;
            font-weight: 600;
            border-bottom: none;
        }

        .form-control {
            background-color: var(--bg-light);
            border: 1px solid var(--border-color);
            color: var(--text-dark);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(255, 154, 158, 0.25);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: #e88a8e;
            border-color: #e88a8e;
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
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
            .user-header {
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
                <li class="nav-item"><a class="nav-link active" href="user.php"><i class="bi bi-person"></i> User</a></li>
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
    <div class="user-header">
        <h2><i class="bi bi-person-gear"></i> Edit User</h2>
        <div class="d-flex flex-wrap gap-2">
            <a href="user.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Form Edit User</h4>
        </div>
        <div class="card-body">
            <form method="post" action="edituser.php?id=<?= $id; ?>">
                <div class="mb-3">
                    <label class="form-label" style="color: var(--primary-color)">Username</label>
                    <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($row['username']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color: var(--primary-color)">Nama User</label>
                    <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($row['nama_user']); ?>" required>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" name="update" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer">
    <p class="mb-0">&copy; 2025 Cafe Randzy | Ini Halaman Edit User 🤗</p>
</footer>

</body>
</html>