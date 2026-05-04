<?php
session_start();

if(!isset($_SESSION["login"]) || $_SESSION["role"] != "admin"){
    echo "<script>
    alert('Akses ditolak!');
    document.location.href = 'login/index.php';
    </script>";
    exit;
}

require 'functions.php';

if (isset($_POST["submit"])) {
    if (tambah($_POST) > 0) {
        echo "
        <script>
            alert('Data berhasil ditambahkan');
            document.location.href = 'index.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Data gagal ditambahkan');
            document.location.href = 'index.php';
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Barang</title>
    <link rel="stylesheet" href="tampilan.css">
</head>
<body>

<h1>Tambah Data Barang</h1>

<a href="index.php" class="kembali">← Kembali ke Home</a>

<form action="" method="post" enctype="multipart/form-data">
    <label for="kategori">Kategori</label>
    <select name="kategori" id="kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <option value="Kaos">Kaos</option>
        <option value="Hoodie">Hoodie</option>
        <option value="Jaket">Jaket</option>
        <option value="Celana">Celana</option>
        <option value="Topi">Topi</option>
    </select>

    <label for="nama">Nama Produk</label>
    <input type="text" name="nama" id="nama" required>

    <label for="harga">Harga Produk</label>
    <input type="number" name="harga" id="harga" required>

    <label for="stok">Stok Produk</label>
    <input type="number" name="stok" id="stok" required>

    <label for="ukuran">Size</label>
    <input type="text" name="ukuran" id="ukuran" required>

    <label for="warna">Warna</label>
    <input type="text" name="warna" id="warna" required>

    <label for="gambar">Gambar</label>
    <input type="file" name="gambar" id="gambar" required>

    <button type="submit" name="submit">Tambah Data</button>
</form>

</body>
</html>