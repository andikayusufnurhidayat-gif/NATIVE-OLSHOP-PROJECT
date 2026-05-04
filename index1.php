<?php
session_start();

if(!isset($_SESSION["login"]) || $_SESSION["role"] != "user"){
    echo "<script>
        alert('Akses ditolak! Hanya untuk user.');
        document.location.href = '../login/index.php';
    </script>";
    exit;
}

require '../functions.php';
$barang = query("SELECT * FROM barang");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Toko Online - User</title>
    <link rel="stylesheet" href="../tampilan.css">
    <style>
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .product-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }
        .product-card h3 {
            margin: 10px 0;
            color: #2c3e50;
        }
        .product-card .price {
            color: #e74c3c;
            font-size: 20px;
            font-weight: bold;
        }
        .product-card form {
            margin-top: 10px;
            padding: 0;
            box-shadow: none;
        }
        .product-card input {
            width: 60px;
            padding: 5px;
            text-align: center;
        }
        .product-card button {
            width: auto;
            padding: 8px 15px;
            margin-top: 5px;
        }
        .cart-link {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="header">
    <h1>🛍️ Selamat Belanja, <?= $_SESSION['username']; ?>!</h1>
    <div>
        <a href="keranjang.php" class="cart-link">🛒 Lihat Keranjang</a>
        <a href="riwayat.php" style="background:#9b59b6; color:white; padding:10px 20px; border-radius:8px;">📋 Riwayat</a>
        <a href="logout.php" style="background:#e74c3c; color:white; padding:10px 20px; border-radius:8px;">Logout</a>
    </div>
</div>

<div class="product-grid">
    <?php foreach ($barang as $row) : ?>
    <div class="product-card">
        <?php if ($row['gambar']) : ?>
            <img src="../images/<?= $row['kategori']; ?>/<?= $row['gambar']; ?>" alt="<?= $row['nama']; ?>">
        <?php else : ?>
            <img src="../images/no-image.png" alt="No Image">
        <?php endif; ?>
        
        <h3><?= $row['nama']; ?></h3>
        <p>Kategori: <?= $row['kategori']; ?></p>
        <p>Ukuran: <?= $row['ukuran']; ?> | Warna: <?= $row['warna']; ?></p>
        <p>Stok: <?= $row['stok']; ?></p>
        <p class="price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
        
        <form action="beli.php" method="post">
            <input type="hidden" name="id" value="<?= $row['id']; ?>">
            <label>Jumlah:</label>
            <input type="number" name="jumlah" value="1" min="1" max="<?= $row['stok']; ?>">
            <button type="submit">+ Tambah ke Keranjang</button>
        </form>
    </div>
    <?php endforeach; ?>
</div>

</body>
</html>