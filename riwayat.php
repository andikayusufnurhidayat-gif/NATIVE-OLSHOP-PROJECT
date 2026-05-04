<?php
session_start();

if(!isset($_SESSION["login"]) || $_SESSION["role"] != "user"){
    header("Location: ../login/index.php");
    exit;
}

require '../functions.php';

$orders = query("SELECT * FROM orders WHERE user_id = {$_SESSION['user_id']} ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pesanan</title>
    <link rel="stylesheet" href="../tampilan.css">
    <style>
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending { background: #f39c12; color: white; }
        .status-processed { background: #3498db; color: white; }
        .status-shipped { background: #9b59b6; color: white; }
        .status-delivered { background: #27ae60; color: white; }
        .status-cancelled { background: #e74c3c; color: white; }
    </style>
</head>
<body>
    <h1>Riwayat Pesanan</h1>
    <a href="index1.php" class="kembali">← Lanjutkan Belanja</a>
    
    <?php if (empty($orders)): ?>
        <p style="text-align: center; margin-top: 50px;">Belum ada pesanan. Yuk belanja dulu!</p>
    <?php else: ?>
        <table border="1" cellpadding="10">
            <tr style="background: #34495e; color: white;">
                <th>No. Order</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Metode Bayar</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= $order['order_number']; ?></td>
                <td><?= date('d/m/Y', strtotime($order['created_at'])); ?></td>
                <td>Rp <?= number_format($order['total_amount'], 0, ',', '.'); ?></td>
                <td>
                    <span class="status status-<?= $order['status']; ?>">
                        <?php 
                            $status_map = [
                                'pending' => 'Menunggu',
                                'processed' => 'Diproses',
                                'shipped' => 'Dikirim',
                                'delivered' => 'Selesai',
                                'cancelled' => 'Dibatalkan'
                            ];
                            echo $status_map[$order['status']];
                        ?>
                    </span>
                </td>
                <td><?= $order['payment_method']; ?></td>
                <td>
                    <a href="invoice.php?id=<?= $order['id']; ?>">Detail</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>