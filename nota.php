<?php
session_start();
include 'koneksi.php';      

date_default_timezone_set('Asia/Jakarta');


if (!isset($_GET['id'])) {
    echo "ID transaksi tidak ditemukan.";
    exit;
}

$id_transaksi = $_GET['id'];

// Get transaction header
$query_header = mysqli_query($koneksi, "
    SELECT t.*, u.nama_user 
    FROM transaksi t
    JOIN user u ON t.id_user = u.id_user
    WHERE t.id_transaksi = '$id_transaksi'
");
$header = mysqli_fetch_assoc($query_header);

// Get transaction details (items)
$query_items = mysqli_query($koneksi, "
    SELECT p.*, m.nama_masakan, m.harga
    FROM pesanan p
    JOIN masakan m ON p.id_menu = m.id_menu
    WHERE p.id_transaksi = '$id_transaksi'
");

// Calculate totals
$total_items = 0;
$subtotal = 0;
while ($item = mysqli_fetch_assoc($query_items)) {
    $total_items += $item['jumlah'];
    $subtotal += $item['subtotal'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Nota Transaksi - Cafe Randzy</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Google Fonts & Bootstrap Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" />

    <style>
        :root {
            --primary-color: #ff8c00;
            --secondary-color: #333;
            --accent-color: #ff4757;
            --bg-dark: #212529;
            --text-light: #e9ecef;
            --receipt-bg: #343a40;
            --receipt-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        body {
            background-color: var(--bg-dark);
            font-family: 'Poppins', sans-serif;
            color: var(--text-light);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .receipt-container {
            width: 100%;
            max-width: 500px;
        }
        
        .receipt {
            background: var(--receipt-bg);
            border-radius: 15px;
            padding: 30px;
            box-shadow: var(--receipt-shadow);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .receipt-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 20px;
        }
        
        .receipt-header h2 {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        
        .receipt-header p {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 3px;
            font-size: 0.9rem;
        }
        
        .receipt-info {
            margin-bottom: 25px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
        }
        
        .info-label {
            color: rgba(255, 255, 255, 0.7);
        }
        
        .info-value {
            font-weight: 500;
        }
        
        .items-table {
            width: 100%;
            margin: 25px 0;
            border-collapse: collapse;
        }
        
        .items-table th {
            text-align: left;
            padding: 10px;
            background-color: rgba(0, 0, 0, 0.2);
            color: var(--primary-color);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .items-table td {
            padding: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .items-table tr:last-child td {
            border-bottom: none;
        }
        
        .total-row {
            background-color: rgba(0, 0, 0, 0.3);
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            color: var(--primary-color);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .thank-you {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px dashed rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            font-style: italic;
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn-print {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-print:hover {
            background-color: #e67e00;
            transform: translateY(-2px);
        }
        
        .btn-back {
            background-color: #495057;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
        }
        
        @media print {
            body {
                background: white;
                color: black;
            }
            .receipt {
                background: white;
                color: black;
                box-shadow: none;
                border: none;
            }
            .action-buttons {
                display: none;
            }
            .receipt-header h2 {
                color: black;
            }
            .items-table th {
                color: black;
            }
            .total-row {
                color: black;
            }
        }
    </style>
</head>
<body>

<div class="receipt-container">
    <div class="receipt">
        <div class="receipt-header">
            <h2>Cafe Randzy</h2>
            <p>Jl. Culinary No. 123, Jakarta</p>
            <p>Telp: (021) 1234-5678</p>
        </div>
        
        <div class="receipt-info">
            <div class="info-row">
                <span class="info-label">No. Transaksi</span>
                <span class="info-value">#<?= str_pad($id_transaksi, 6, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal</span>
                <span class="info-value"><?= date('D/m/y', strtotime($header['tanggal'])) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Kasir</span>
                <span class="info-value"><?= htmlspecialchars($header['nama_user']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Pelanggan</span>
                <span class="info-value"><?= htmlspecialchars($header['nama_konsumen']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value"><?= htmlspecialchars($header['status']) ?></span>
            </div>
        </div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                mysqli_data_seek($query_items, 0); // Reset pointer to beginning
                while ($item = mysqli_fetch_assoc($query_items)): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nama_masakan']) ?></td>
                        <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td><?= $item['jumlah'] ?></td>
                        <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div class="total-row">
            <span>Total Item</span>
            <span><?= $total_items ?></span>
        </div>
        
        <div class="total-row">
            <span>Total Pembayaran</span>
            <span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
        </div>
        
        <div class="thank-you">
            Terima kasih telah berkunjung!<br>
            Silahkan datang kembali
        </div>
    </div>
    
    <div class="action-buttons">
        <button class="btn-print" onclick="window.print()">
            <i class="bi bi-printer-fill"></i> Cetak Nota
        </button>
        <a href="transaksi.php" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

</body>
</html>