<?php
session_start();

if(!isset($_SESSION["login"]) || $_SESSION["role"] != "user"){
    echo "<script>
        alert('Akses ditolak!');
        document.location.href = '../login/index.php';
    </script>";
    exit;
}

require '../functions.php';

$id = $_POST["id"];
$jumlah = max(1, (int)$_POST["jumlah"]);

$barang = query("SELECT * FROM barang WHERE id=$id")[0];

// Cek stok
if ($jumlah > $barang['stok']) {
    echo "<script>
        alert('Stok tidak mencukupi! Stok tersedia: {$barang['stok']}');
        window.location.href = 'index1.php';
    </script>";
    exit;
}

$item = [
    "id" => $barang["id"],
    "nama" => $barang["nama"],
    "harga" => $barang["harga"],
    "jumlah" => $jumlah
];

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION["keranjang"])) {
    $_SESSION["keranjang"] = [];
}

// Cek apakah barang sudah ada di keranjang
$found = false;
foreach ($_SESSION["keranjang"] as $key => $cart_item) {
    if ($cart_item["id"] == $id) {
        $_SESSION["keranjang"][$key]["jumlah"] += $jumlah;
        $found = true;
        break;
    }
}

if (!$found) {
    $_SESSION["keranjang"][] = $item;
}

header("Location: index1.php");
exit;
?>