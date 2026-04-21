<?php
include 'koneksi.php'; // Koneksi ke database

if (isset($_GET['id'])) {
    $id_user = $_GET['id']; // Ambil ID user dari URL

    // Query untuk menghapus user berdasarkan id_user
    $query = "DELETE FROM user WHERE id_user = '$id_user'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>alert('User berhasil dihapus'); window.location='user.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus user'); window.location='user.php';</script>";
    }
} else {
    echo "<script>alert('ID user tidak ditemukan'); window.location='user.php';</script>";
}
?>