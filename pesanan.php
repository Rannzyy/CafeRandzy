<?php
include_once("config.php");
$id_masakan = isset($_GET['id']) ? intval($_GET['id']) : 0;
$masakan = null;

if ($id_masakan > 0) {
    $result  = mysqli_query($conn, "SELECT * FROM masakan WHERE id_masakan='$id_masakan'");
    $masakan = mysqli_fetch_assoc($result);
}
if (!$masakan) {
    echo "<h3>Menu tidak ditemukan!</h3>";
    exit;
}

if (isset($_POST['pesan'])) {
    $nama_pemesan = mysqli_real_escape_string($conn, $_POST['nama_pemesan']);
    $jumlah       = intval($_POST['jumlah']);
    $id_masakan   = intval($_POST['id_masakan']);
    // Ubah format tanggal
    $tanggal_input = $_POST['tanggal_pesanan'];
    $tanggal = date('Y-m-d H:i:s', strtotime($tanggal_input));

    $cek_stok = mysqli_query($conn, "SELECT stok FROM masakan WHERE id_masakan='$id_masakan'");
    $stok     = mysqli_fetch_row($cek_stok)[0];

    if ($jumlah > $stok) {
        echo "<script>alert('Stok tidak cukup!'); window.location='memas.php';</script>";
        exit;
    }

    $query = "INSERT INTO pesanan (id_masakan, nama_pemesan, jumlah, tanggal)
              VALUES ('$id_masakan', '$nama_pemesan', '$jumlah', '$tanggal')";
    mysqli_query($conn, $query);

    mysqli_query($conn, "UPDATE masakan SET stok = stok - $jumlah WHERE id_masakan = $id_masakan");

    echo "<script>alert('Pesanan berhasil!'); window.location='memas.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Pesan Masakan</title>
    <style>
        /* CSS untuk mempercantik tampilan form pesan masakan */
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
        }

        .pesan-box {
            background: #fff;
            padding: 28px 32px;
            border-radius: 8px;
            max-width: 400px;
            margin: 60px auto;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        .pesan-box h2 {
            margin-top: 0;
        }

        .pesan-box label {
            display: block;
            margin: 12px 0 6px;
        }

        .pesan-box input[type="text"],
        .pesan-box input[type="number"],
        .pesan-box input[type="datetime-local"] {
            width: 100%;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .pesan-box button {
            margin-top: 18px;
            padding: 10px 22px;
            background: #27ae60;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
        }

        .pesan-box a {
            display: inline-block;
            margin-top: 18px;
            color: #007bff;
            text-decoration: none;
        }

        .stok-info {
            color: #888;
            font-size: 14px;
            margin-bottom: 8px;
        }
    </style>
</head>

<body>
    <!-- Kotak form pemesanan masakan -->
    <div class="pesan-box">
        <!-- Judul, menampilkan nama masakan yang dipesan -->
        <h2>Pesan: <?= htmlspecialchars($masakan['nama_masakan']) ?></h2>
        <!-- Info stok tersedia -->
        <div class="stok-info">Stok tersedia: <?= $masakan['stok'] ?></div>

        <!-- Form pemesanan -->
        <form method="post">
            <!-- Hidden input untuk id masakan -->
            <input type="hidden" name="id_masakan" value="<?= $masakan['id_masakan'] ?>">

            <label>Nama Pemesan:</label>
            <input type="text" name="nama_pemesan" required>

            <label>Jumlah:</label>
            <input type="number" name="jumlah" min="1" max="<?= $masakan['stok'] ?>" value="1" required>

            <label>Tanggal Pesanan:</label>
            <input type="datetime-local" name="tanggal_pesanan" value="<?= date('Y-m-d\TH:i') ?>" required>

            <button type="submit" name="pesan">Pesan</button>
        </form>

        <!-- Link kembali ke halaman menu -->
        <a href="memas.php">&laquo; Kembali ke Menu</a>
    </div>
</body>

</html>