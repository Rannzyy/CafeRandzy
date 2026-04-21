<?php 
include_once("koneksi.php");

// Cek apakah ID transaksi dikirim melalui URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID Transaksi tidak ditemukan.");
}

$id = $_GET['id'];

// Ambil data transaksi berdasarkan ID
$result = mysqli_query($koneksi, 
    "SELECT transaksi.*, masakan.id_menu, masakan.nama_masakan, masakan.harga, 
            user.id_user, user.username 
     FROM transaksi 
     JOIN masakan ON transaksi.id_menu = masakan.id_menu
     JOIN user ON transaksi.id_user = user.id_user
     WHERE transaksi.id_transaksi = $id");

$row = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if (!$row) {
    die("Transaksi tidak ditemukan.");
}

// Ambil daftar menu dan karyawan untuk dropdown
$menus = mysqli_query($koneksi, "SELECT * FROM masakan");
$users = mysqli_query($koneksi, "SELECT * FROM user");

// Proses update transaksi
if (isset($_POST['update'])) {
    $id_menu = $_POST['id_menu'];
    $id_user = $_POST['id_user'];
    $jumlah = $_POST['jumlah'];
    $nama_konsumen = mysqli_real_escape_string($koneksi, $_POST['nama_konsumen']);


    // Ambil harga dari menu yang dipilih
    $menu_query = mysqli_query($koneksi, "SELECT harga FROM masakan WHERE id_menu = $id_menu");
    $menu_data = mysqli_fetch_assoc($menu_query);
    $harga = $menu_data['harga'];

    // Hitung total harga baru
    $total_harga = $jumlah * $harga;

    // Update data transaksi
    $query = "UPDATE transaksi 
          SET id_menu='$id_menu', id_user='$id_user', jumlah='$jumlah', total_harga='$total_harga', nama_konsumen='$nama_konsumen' 
          WHERE id_transaksi=$id";

    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Transaksi berhasil diperbarui!'); window.location='transaksi.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui transaksi!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Transaksi - Cafe Randzy</title>
    <link rel="stylesheet" href="style.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Google Fonts & Bootstrap Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <style>

        .container {
            margin-top: 50px;
        }

        .form-control {
            border-radius: 10px;
            transition: all 0.3s ease-in-out;
        }

        .form-control:focus {
            transform: scale(1.02);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        .btn-custom {
            background-color: #f8b400;
            border: none;
            transition: all 0.3s ease-in-out;
        }

        .btn-custom:hover {
            background-color: #e69c00;
            transform: scale(1.05);
        }

        .footer {
            background: rgba(0, 0, 0, 0.8);
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: auto;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-cup-hot"></i> Cafe Mazz Randzy</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="memas.php"><i class="bi bi-card-list"></i> Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="user.php"><i class="bi bi-person"></i> User</a></li>
                    <li class="nav-item"><a class="nav-link active" href="transaksi.php"><i class="bi bi-cash"></i> Transaksi</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Container Form -->
    <div class="container">
        <div class="card bg-dark text-white shadow-lg p-4" style="border-radius: 15px;">
            <div class="card-header bg-warning text-dark text-center">
                <h3><i class="bi bi-pencil-square"></i> Edit Transaksi</h3>
            </div>
            <div class="card-body">
                <form method="post" action="edittransaksi.php?id=<?= $id; ?>">
                    <div class="mb-3">
                        <label for="id_menu" class="form-label">Pilih Menu</label>
                        <select name="id_menu" class="form-control" required>
                            <?php while ($menu = mysqli_fetch_assoc($menus)) { ?>
                                <option value="<?= $menu['id_menu']; ?>" <?= ($menu['id_menu'] == $row['id_menu']) ? 'selected' : ''; ?>>
                                    <?= $menu['nama_masakan']; ?> - Rp <?= number_format($menu['harga'], 0, ',', '.'); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                    <label for="nama_konsumen" class="form-label">Nama Konsumen</label>
                    <input type="text" class="form-control" name="nama_konsumen" value="<?= htmlspecialchars($row['nama_konsumen']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="id_user" class="form-label">Pilih Karyawan</label>
                        <select name="id_user" class="form-control" required>
                            <?php while ($user = mysqli_fetch_assoc($users)) { ?>
                                <option value="<?= $user['id_user']; ?>" <?= ($user['id_user'] == $row['id_user']) ? 'selected' : ''; ?>>
                                    <?= $user['username']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" class="form-control" name="jumlah" value="<?= $row['jumlah']; ?>" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="transaksi.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <button type="submit" name="update" class="btn btn-custom"><i class="bi bi-check-circle"></i> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Cafe Randzy | Ini Adalah Halaman Edit Transaksi 🤗 </p>
    </footer>

</body>
</html>
$jumlah