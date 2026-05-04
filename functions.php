<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "root", "", "olshop");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function uploadGambar($kategori) {
    $namaFile = $_FILES['gambar']['name'];
    $tmpName = $_FILES['gambar']['tmp_name'];
    $error = $_FILES['gambar']['error'];
    $size = $_FILES['gambar']['size'];

    if ($error === 4) return false;

    $extValid = ['jpg','jpeg','png'];
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ext, $extValid)) return false;

    if ($size > 2000000) {
        echo "Ukuran terlalu besar";
        return false;
    }

    // Buat folder jika belum ada
    $folder = "images/$kategori";
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $namaBaru = uniqid().'.'.$ext;
    move_uploaded_file($tmpName, "$folder/$namaBaru");
    return $namaBaru;
}

function tambah($data){
    global $conn;

    $kategori = htmlspecialchars($data["kategori"]);
    $nama = htmlspecialchars($data["nama"]);
    $harga = htmlspecialchars($data["harga"]);
    $stok = htmlspecialchars($data["stok"]);
    $ukuran = htmlspecialchars($data["ukuran"]);
    $warna = htmlspecialchars($data["warna"]);

    $gambar = uploadGambar($kategori);
    if (!$gambar) {
        return 0;
    }

    $query = "INSERT INTO barang (kategori, nama, harga, stok, ukuran, warna, gambar)
              VALUES ('$kategori','$nama','$harga','$stok','$ukuran','$warna','$gambar')";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function ubah($data){
    global $conn;

    $id = $data["id"];
    $kategori = htmlspecialchars($data["kategori"]);
    $nama = htmlspecialchars($data["nama"]);
    $harga = htmlspecialchars($data["harga"]);
    $stok = htmlspecialchars($data["stok"]);
    $ukuran = htmlspecialchars($data["ukuran"]);
    $warna = htmlspecialchars($data["warna"]);
    $gambarLama = $data["gambarLama"];

    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $barang = query("SELECT kategori FROM barang WHERE id=$id")[0];
        $path = "images/".$barang['kategori']."/".$gambarLama;
        if(file_exists($path)){
            unlink($path);
        }
        $gambar = uploadGambar($kategori);
        if (!$gambar) return 0;
    }

    $query = "UPDATE barang SET
        kategori='$kategori',
        nama='$nama',
        harga='$harga',
        stok='$stok',
        ukuran='$ukuran',
        warna='$warna',
        gambar='$gambar'
        WHERE id=$id";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function hapus($id){
    global $conn;

    $barang = query("SELECT kategori, gambar FROM barang WHERE id = $id")[0];
    $path = "images/".$barang['kategori']."/".$barang['gambar'];
    if (file_exists($path)) {
        unlink($path);
    }

    mysqli_query($conn, "DELETE FROM barang WHERE id = $id");
    return mysqli_affected_rows($conn);
}
?>