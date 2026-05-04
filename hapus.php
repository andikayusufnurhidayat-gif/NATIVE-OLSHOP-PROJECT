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

$id = isset($_GET['id']) ? $_GET['id'] : 0;

if(hapus($id) > 0 ) {
    echo "
        <script>
            alert('Data berhasil dihapus!');
            document.location.href = 'index.php';
        </script>
    ";
} else {
    echo "
        <script>
            alert('Data gagal dihapus!');
            document.location.href = 'index.php';
        </script>
    ";
}
?>