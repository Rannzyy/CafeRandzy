<?php
include_once("koneksi.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id_transaksi']);
    $status = $_POST['status'];

    // Validasi status hanya boleh salah satu dari 3 opsi
    if (in_array($status, ['Lunas', 'Pending', 'Batal'])) {
        $query = "UPDATE transaksi SET status = '$status' WHERE id_transaksi = $id";
        mysqli_query($koneksi, $query);
    }

    header("Location: transaksi.php");
    exit;
}
?>
