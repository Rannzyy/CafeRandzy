<?php
session_start();
include_once("koneksi.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    echo "<script>alert('Keranjang kosong!'); window.location='cart.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pemesan = mysqli_real_escape_string($koneksi, $_POST['nama_pemesan']);
    $id_user = (int)$_POST['id_user']; // waiter dari dropdown
    $tanggal_checkout = $_POST['tanggal_checkout'];
    $status = $_POST['status'] ?? 'Pending';

    $total_harga = 0;
    foreach ($cart as $item) {
        $total_harga += $item['jumlah'] * $item['harga'];
    }

    // 1. Insert ke transaksi dulu
    $stmt_trans = $koneksi->prepare("INSERT INTO transaksi (id_user, tanggal, total, nama_konsumen, status) VALUES (?, ?, ?, ?, ?)");
    $stmt_trans->bind_param("isdss", $id_user, $tanggal_checkout, $total_harga, $nama_pemesan, $status);
    if (!$stmt_trans->execute()) {
        echo "<script>alert('Gagal menyimpan transaksi'); window.location='cart.php';</script>";
        exit;
    }

    $id_transaksi = $stmt_trans->insert_id;
    $stmt_trans->close();

    $success = true;

    // 2. Insert ke pesanan per item
    $stmt_pesanan = $koneksi->prepare("INSERT INTO pesanan (id_transaksi, id_menu, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt_pesanan) {
        echo "<script>alert('Gagal menyiapkan detail pesanan'); window.location='cart.php';</script>";
        exit;
    }

    foreach ($cart as $id_menu => $item) {
        $jumlah = (int)$item['jumlah'];
        $harga = (int)$item['harga'];
        $subtotal = $jumlah * $harga;

        // cek stok
        $cekStok = $koneksi->prepare("SELECT stok FROM masakan WHERE id_menu = ?");
        $cekStok->bind_param("i", $id_menu);
        $cekStok->execute();
        $stokResult = $cekStok->get_result()->fetch_assoc();
        $cekStok->close();

        if (!$stokResult || $stokResult['stok'] < $jumlah) {
            echo "<script>alert('Stok tidak cukup untuk menu {$item['nama_masakan']}'); window.location='cart.php';</script>";
            exit;
        }

        // simpan detail pesanan
        $stmt_pesanan->bind_param("iiiii", $id_transaksi, $id_menu, $jumlah, $harga, $subtotal);
        if (!$stmt_pesanan->execute()) {
            $success = false;
            break;
        }

        // update stok
        $updateStok = $koneksi->prepare("UPDATE masakan SET stok = stok - ? WHERE id_menu = ?");
        $updateStok->bind_param("ii", $jumlah, $id_menu);
        $updateStok->execute();
        $updateStok->close();
    }

    $stmt_pesanan->close();

    if ($success) {
        unset($_SESSION['cart']);
        echo "<script>alert('Checkout berhasil!'); window.location='transaksi.php?nota={$id_transaksi}';</script>";
        exit;
    } else {
        echo "<script>alert('Checkout gagal!'); window.location='cart.php';</script>";
        exit;
    }
}
