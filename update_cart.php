<?php
session_start();
include 'koneksi.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
<div class="container mt-5">
    <h2 class="mb-4">🛒 Keranjang Anda</h2>
    <a href="memas.php" class="btn btn-secondary mb-3">← Kembali ke Menu</a>

    <?php if (empty($cart)): ?>
        <div class="alert alert-warning text-dark">Keranjang masih kosong.</div>
    <?php else: ?>
        <form method="post" action="cart_action.php?action=update">
            <table class="table table-dark table-bordered text-center">
                <thead class="table-warning text-dark">
                    <tr>
                        <th>Nama Menu</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $id => $qty):
                        $query = mysqli_query($koneksi, "SELECT * FROM masakan WHERE id_menu = $id");
                        $row = mysqli_fetch_assoc($query);
                        $subtotal = $row['harga'] * $qty;
                        $total += $subtotal;
                    ?>
                        <tr>
                            <td><?= $row['nama_masakan']; ?></td>
                            <td>
                                <input type="number" name="qty[<?= $id ?>]" value="<?= $qty ?>" min="1" class="form-control text-center">
                            </td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                            <td>
                                <a href="cart_action.php?action=remove&id=<?= $id ?>" class="btn btn-danger btn-sm">🗑 Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h4>Total Bayar: <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></h4>

            <div class="d-flex justify-content-between mt-3">
                <div>
                    <a href="cart_action.php?action=clear" class="btn btn-warning">Kosongkan Keranjang</a>
                </div>
                <div>
                    <button type="submit" class="btn btn-info">🔁 Update Jumlah</button>
                    <a href="checkout.php" class="btn btn-success">💳 Checkout</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
