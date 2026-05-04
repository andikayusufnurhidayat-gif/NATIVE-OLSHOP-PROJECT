<?php
session_start();

if(!isset($_SESSION["login"]) || $_SESSION["role"] != "user"){
    header("Location: ../login/index.php");
    exit;
}

if (empty($_SESSION["keranjang"])) {
    header("Location: index1.php");
    exit;
}

require '../functions.php';

// Hitung total
$total = 0;
foreach ($_SESSION["keranjang"] as $item) {
    $total += $item["harga"] * $item["jumlah"];
}

if (isset($_POST["checkout"])) {
    $address = htmlspecialchars($_POST["address"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $payment = $_POST["payment"];
    $notes = htmlspecialchars($_POST["notes"]);
    
    // Generate nomor order unik
    $order_number = "INV-" . date("Ymd") . "-" . rand(1000, 9999);
    $user_id = $_SESSION["user_id"];
    $username = $_SESSION["username"];
    
    // Simpan ke database
    $query = "INSERT INTO orders (order_number, user_id, username, total_amount, payment_method, shipping_address, phone, notes) 
              VALUES ('$order_number', '$user_id', '$username', '$total', '$payment', '$address', '$phone', '$notes')";
    
    if (mysqli_query($conn, $query)) {
        $order_id = mysqli_insert_id($conn);
        
        // Simpan detail item
        foreach ($_SESSION["keranjang"] as $item) {
            $subtotal = $item["harga"] * $item["jumlah"];
            $query_item = "INSERT INTO order_items (order_id, product_name, price, quantity, subtotal) 
                          VALUES ('$order_id', '{$item['nama']}', '{$item['harga']}', '{$item['jumlah']}', '$subtotal')";
            mysqli_query($conn, $query_item);
        }
        
        // Kosongkan keranjang
        unset($_SESSION["keranjang"]);
        
        // Redirect ke invoice
        header("Location: invoice.php?id=$order_id");
        exit;
    } else {
        $error = "Checkout gagal! Silakan coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="../tampilan.css">
    <style>
        .checkout-container {
            display: flex;
            gap: 30px;
            max-width: 1200px;
            margin: auto;
        }
        .checkout-form {
            flex: 2;
        }
        .order-summary {
            flex: 1;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            height: fit-content;
        }
        .order-summary h3 {
            margin-top: 0;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .total {
            font-size: 20px;
            font-weight: bold;
            color: #e74c3c;
            border-top: 2px solid #ddd;
            padding-top: 10px;
            margin-top: 10px;
        }
        button {
            background: #27ae60;
            font-size: 18px;
        }
        button:hover {
            background: #219a52;
        }
    </style>
</head>
<body>
    <h1>Checkout</h1>
    <a href="keranjang.php" class="kembali">← Kembali ke Keranjang</a>
    
    <?php if (isset($error)): ?>
        <p style="color: red; text-align: center;"><?= $error; ?></p>
    <?php endif; ?>
    
    <div class="checkout-container">
        <div class="checkout-form">
            <form method="post">
                <label>Alamat Pengiriman *</label>
                <textarea name="address" rows="3" required placeholder="Jl. Contoh No. 123, Kota, Kode Pos"></textarea>
                
                <label>Nomor Telepon *</label>
                <input type="tel" name="phone" required placeholder="081234567890">
                
                <label>Metode Pembayaran *</label>
                <select name="payment" required>
                    <option value="">-- Pilih Metode --</option>
                    <option value="COD">COD (Bayar di Tempat)</option>
                    <option value="Bank Transfer">Bank Transfer BCA/BNI/Mandiri</option>
                    <option value="QRIS">QRIS (Gopay/OVO/Dana)</option>
                </select>
                
                <label>Catatan (opsional)</label>
                <textarea name="notes" rows="2" placeholder="Catatan untuk penjual..."></textarea>
                
                <button type="submit" name="checkout">✅ Konfirmasi Pesanan</button>
            </form>
        </div>
        
        <div class="order-summary">
            <h3>Ringkasan Pesanan</h3>
            <?php foreach ($_SESSION["keranjang"] as $item): ?>
                <div class="summary-item">
                    <span><?= $item['nama']; ?> x<?= $item['jumlah']; ?></span>
                    <span>Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?></span>
                </div>
            <?php endforeach; ?>
            <div class="summary-item total">
                <span>Total</span>
                <span>Rp <?= number_format($total, 0, ',', '.'); ?></span>
            </div>
        </div>
    </div>
</body>
</html>