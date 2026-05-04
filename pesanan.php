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

// Update status jika ada
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status = '$new_status' WHERE id = $order_id");
    echo "<script>alert('Status pesanan diupdate!');</script>";
}

$orders = query("SELECT * FROM orders ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Pesanan - Admin</title>
    <link rel="stylesheet" href="tampilan.css">
    <style>
        .status-select {
            padding: 5px;
            border-radius: 5px;
        }
        .status-pending { background: #f39c12; color: white; padding: 3px 8px; border-radius: 20px; display: inline-block; }
        .status-processed { background: #3498db; color: white; padding: 3px 8px; border-radius: 20px; display: inline-block; }
        .status-shipped { background: #9b59b6; color: white; padding: 3px 8px; border-radius: 20px; display: inline-block; }
        .status-delivered { background: #27ae60; color: white; padding: 3px 8px; border-radius: 20px; display: inline-block; }
        .status-cancelled { background: #e74c3c; color: white; padding: 3px 8px; border-radius: 20px; display: inline-block; }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .back-btn {
            background: #3498db;
            color: white;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>📦 Manajemen Pesanan</h1>
    <div>
        <span>👑 Halo, Admin <?= $_SESSION['username']; ?></span>
        <a href="index.php" class="back-btn">← Kembali ke Dashboard</a>
        <a href="logout.php" style="background:#e74c3c; color:white; padding:8px 15px; border-radius:8px; text-decoration:none;">Logout</a>
    </div>
</div>

<?php if (empty($orders)): ?>
    <p style="text-align: center; margin-top: 50px;">Belum ada pesanan masuk.</p>
<?php else: ?>
    <table border="1" cellpadding="10" style="width:100%; border-collapse:collapse;">
        <tr style="background: #34495e; color: white;">
            <th>No. Order</th>
            <th>Pembeli</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Metode Bayar</th>
            <th>Aksi</th>
         </tr>
        <?php foreach ($orders as $order): ?>
        <tr>
            <td><?= $order['order_number']; ?></td>
            <td><?= $order['username']; ?></td>
            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
            <td>Rp <?= number_format($order['total_amount'], 0, ',', '.'); ?></td>
            <td>
                <span class="status-<?= $order['status']; ?>">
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
                <a href="detail_pesanan.php?id=<?= $order['id']; ?>">Detail</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</body>
</html>