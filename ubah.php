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

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id = $_GET["id"];
$brg = query("SELECT * FROM barang WHERE id = $id");

if (!$brg) {
    header("Location: index.php");
    exit;
}

$brg = $brg[0];

if (isset($_POST["submit"])) {
    if (ubah($_POST) > 0) {
        echo "
        <script>
            alert('Data berhasil diubah!');
            document.location.href = 'index.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Data gagal diubah!');
            document.location.href = 'index.php';
        </script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Barang</title>
    <link rel="stylesheet" href="tampilan.css">
</head>
<body>

<h1>Ubah Data Barang</h1>

<form action="" method="post" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?= $brg['id']; ?>">
    <input type="hidden" name="gambarLama" value="<?= $brg['gambar']; ?>">

    <label>Kategori</label>
    <select name="kategori" required>
        <option value="<?= $brg['kategori']; ?>"><?= $brg['kategori']; ?></option>
        <option value="Kaos">Kaos</option>
        <option value="Hoodie">Hoodie</option>
        <option value="Jaket">Jaket</option>
        <option value="Celana">Celana</option>
        <option value="Topi">Topi</option>
    </select>

    <label>Nama Produk</label>
    <input type="text" name="nama" required value="<?= $brg['nama']; ?>">

    <label>Harga Produk</label>
    <input type="number" name="harga" required value="<?= $brg['harga']; ?>">

    <label>Stok Produk</label>
    <input type="number" name="stok" required value="<?= $brg['stok']; ?>">

    <label>Size</label>
    <input type="text" name="ukuran" required value="<?= $brg['ukuran']; ?>">

    <label>Warna</label>
    <input type="text" name="warna" required value="<?= $brg['warna']; ?>">

    <label>Gambar Saat Ini</label><br>
    <img src="images/<?= $brg['kategori']; ?>/<?= $brg['gambar']; ?>" width="120"><br><br>

    <label>Ganti Gambar (opsional)</label>
    <input type="file" name="gambar" accept="image/*">

    <button type="submit" name="submit">Ubah Data</button>

</form>

</body>
</html>