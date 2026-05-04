<?php
session_start();

if(!isset($_SESSION["login"]) || $_SESSION["role"] != "user"){
    header("Location: ../login/index.php");
    exit;
}

require '../functions.php';

$id = $_GET['id'];
$order = query("SELECT * FROM orders WHERE id = $id AND user_id = {$_SESSION['user_id']}")[0];
$items = query("SELECT * FROM order_items WHERE order_id = $id");

if (!$order) {
    header("Location: index1.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice - <?= $order['order_number']; ?></title>
    <link rel="stylesheet" href="../tampilan.css">
    <style>
        .invoice {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .invoice-header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending { background: #f39c12; color: white; }
        .status-processed { background: #3498db; color: white; }
        .status-shipped { background: #9b59b6; color: white; }
        .status-delivered { background: #27ae60; color: white; }
        .info-row {
            display: flex;
            margin-bottom: 10px;
        }
        .info-label {
            width: 150px;
            font-weight: bold;
        }
        table {
            width: 100%;
            margin: 20px 0;
        }
        .total-row {
            font-size: 18px;
            font-weight: bold;
            background: #f8f9fa;
        }
        .print-btn {
            background: #3498db;
            margin-top: 20px;
        }
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .invoice { box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="invoice">
        <div class="invoice-header">
            <h1>TOKO NEXTWEAR</h1>
            <p>Jl. Contoh No. 123 | Telp: 0812-3456-7890</p>
            <h3>INVOICE</h3>
            <p><?= $order['order_number']; ?></p>
        </div>
        
        <div class="info-row">
            <div class="info-label">Tanggal Order</div>
            <div>: <?= date('d/m/Y H:i', strtotime($order['created_at'])); ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">Status</div>
            <div>: 
                <span class="status status-<?= $order['status']; ?>">
                    <?= ucfirst($order['status']); ?>
                </span>
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">Alamat Pengiriman</div>
            <div>: <?= nl2br($order['shipping_address']); ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">No. Telepon</div>
            <div>: <?= $order['phone']; ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">Metode Pembayaran</div>
            <div>: <?= $order['payment_method']; ?></div>
        </div>
        
        <table border="1" cellpadding="10">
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
            <tr class="total-row">
                <td colspan="3" align="right"><strong>TOTAL</strong></td>
                <td><strong>Rp <?= number_format($order['total_amount'], 0, ',', '.'); ?></strong></td>
            </tr>
        </table>
        
        <div style="text-align: center; margin-top: 30px;">
            <p>Terima kasih telah berbelanja di Toko NEXTWEAR!</p>
            <p>Pesanan akan diproses dalam 1x24 jam</p>
        </div>
        
        <div class="no-print" style="text-align: center;">
            <button onclick="window.print()" class="print-btn">🖨️ Cetak Invoice</button>
            <a href="index1.php" class="kembali" style="display: inline-block; margin-left: 10px;">← Lanjutkan Belanja</a>
        </div>
    </div>
</body>
</html>