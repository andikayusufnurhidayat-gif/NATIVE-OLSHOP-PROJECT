<?php
session_start();

if(!isset($_SESSION["login"]) || $_SESSION["role"] != "admin"){
    echo "<script>
    alert('Akses ditolak!');
    document.location.href = 'login/index.php';
    </script>";
    exit;
}

require 'functions.php';  // ← langsung, karena file functions.php di folder yang sama

$id = $_GET['id'];
$order = query("SELECT * FROM orders WHERE id = $id")[0];
$items = query("SELECT * FROM order_items WHERE order_id = $id");

if (!$order) {
    header("Location: pesanan.php");
    exit;
}

if (isset($_POST['update'])) {
    $new_status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status = '$new_status' WHERE id = $id");
    echo "<script>alert('Status diupdate!'); window.location.href='pesanan.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Pesanan #<?= $order['order_number']; ?></title>
    <link rel="stylesheet" href="tampilan.css">
    <style>
        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .status-select {
            padding: 8px;
            border-radius: 5px;
            margin-right: 10px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #3498db;
        }
    </style>
</head>
<body>
    <h1>Detail Pesanan</h1>
    <a href="pesanan.php" class="back-link">← Kembali ke Daftar Pesanan</a>
    
    <div class="info-box">
        <h3>Informasi Pembeli</h3>
        <p><strong>No. Order:</strong> <?= $order['order_number']; ?></p>
        <p><strong>Username:</strong> <?= $order['username']; ?></p>
        <p><strong>Tanggal Order:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
        <p><strong>Alamat:</strong> <?= nl2br($order['shipping_address']); ?></p>
        <p><strong>Telepon:</strong> <?= $order['phone']; ?></p>
        <p><strong>Metode Pembayaran:</strong> <?= $order['payment_method']; ?></p>
        <p><strong>Catatan:</strong> <?= $order['notes'] ?: '-'; ?></p>
        
        <form method="post" style="margin-top: 15px;">
            <label><strong>Update Status:</strong></label>
            <select name="status" class="status-select">
                <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : ''; ?>>Menunggu</option>
                <option value="processed" <?= $order['status'] == 'processed' ? 'selected' : ''; ?>>Diproses</option>
                <option value="shipped" <?= $order['status'] == 'shipped' ? 'selected' : ''; ?>>Dikirim</option>
                <option value="delivered" <?= $order['status'] == 'delivered' ? 'selected' : ''; ?>>Selesai</option>
                <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Dibatalkan</option>
            </select>
            <button type="submit" name="update">Update Status</button>
        </form>
    </div>
    
    <h3>Daftar Produk</h3>
    <table border="1" cellpadding="10" style="width:100%; border-collapse:collapse;">
        <tr style="background: #34495e; color: white;">
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= $item['product_name']; ?></td>
            <td>Rp <?= number_format($item['price'], 0, ',', '.'); ?></td>
            <td><?= $item['quantity']; ?></td>
            <td>Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <div style="text-align: right; margin-top: 20px; font-size: 20px;">
        <strong>Total: Rp <?= number_format($order['total_amount'], 0, ',', '.'); ?></strong>
    </div>
</body>
</html>