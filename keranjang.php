<?php
session_start();

if(!isset($_SESSION["login"]) || $_SESSION["role"] != "user"){
    header("Location: ../login/index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="../tampilan.css">
    <style>
        table { width: 100%; }
        .total { font-size: 24px; font-weight: bold; color: #e74c3c; text-align: right; margin-top: 20px; }
        .checkout { background: #27ae60; }
    </style>
</head>
<body>
    <h1>🛒 Keranjang Belanja Anda</h1>
    <a href="index1.php" class="kembali">← Lanjutkan Belanja</a>
    
    <?php if (empty($_SESSION["keranjang"])) : ?>
        <p style="text-align: center; margin-top: 50px;">Keranjang kosong! Silakan belanja dulu.</p>
    <?php else : ?>
        <table border="1" cellpadding="10">
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
            <?php 
            $no = 1;
            $total = 0;
            foreach ($_SESSION["keranjang"] as $key => $item) :
                $subtotal = $item["harga"] * $item["jumlah"];
                $total += $subtotal;
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $item["nama"]; ?></td>
                <td>Rp <?= number_format($item["harga"], 0, ',', '.'); ?></td>
                <td><?= $item["jumlah"]; ?></td>
                <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                <td><a href="hapuskeranjang.php?id=<?= $key; ?>" onclick="return confirm('Hapus item ini?')">Hapus</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
        
        <div class="total">
            Total: Rp <?= number_format($total, 0, ',', '.'); ?>
        </div>
        <form action="checkout.php" method="post">
    <button type="submit" class="checkout">✅ Checkout</button>
</form>
    <?php endif; ?>
</body>
</html>