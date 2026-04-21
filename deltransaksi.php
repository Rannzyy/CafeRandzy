<?php 
include_once("koneksi.php");

// Pastikan ID transaksi dikirim melalui URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID Transaksi tidak ditemukan.");
}

$id = $_GET['id'];

// Query untuk menghapus transaksi berdasarkan ID
$query = "DELETE FROM transaksi WHERE id_transaksi = $id";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Transaksi berhasil dihapus!'); window.location='transaksi.php';</script>";
    exit();
} else {
    echo "<script>alert('Gagal menghapus transaksi!'); window.location='transaksi.php';</script>";
}
?>
