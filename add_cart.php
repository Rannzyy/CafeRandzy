<?php
session_start();
include_once("koneksi.php");

// Simpan parameter filter dari URL
$filter_params = $_GET;
unset($filter_params['success']); // Hapus parameter success jika ada

// Pastikan data terkirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id_menu']);
    $jumlah = intval($_POST['jumlah']);

    if ($id && $jumlah > 0) {
        // Ambil data menu dari database
        $query = mysqli_query($koneksi, "SELECT * FROM masakan WHERE id_menu = $id");
        $data = mysqli_fetch_assoc($query);

        if ($data) {
            // Cek stok tersedia
            if ($data['stok'] < $jumlah) {
                header("Location: memas.php?" . http_build_query($filter_params) . "&success=0");
                exit;
            }

            // Siapkan data masakan
            $menu = [
                'id_menu' => $id,
                'nama_masakan' => $data['nama_masakan'],
                'harga' => $data['harga'],
                'jumlah' => $jumlah,
                'gambar' => $data['gambar']
            ];

            // Tambahkan ke cart (session)
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['jumlah'] += $jumlah;
            } else {
                $_SESSION['cart'][$id] = $menu;
            }

            // Redirect kembali ke halaman menu dengan parameter filter
            header("Location: memas.php?" . http_build_query($filter_params) . "&success=1");
            exit;
        }
    }
}

// Jika tidak valid, kembalikan ke menu dengan parameter filter
header("Location: memas.php?" . http_build_query($filter_params) . "&success=0");
exit;
?>