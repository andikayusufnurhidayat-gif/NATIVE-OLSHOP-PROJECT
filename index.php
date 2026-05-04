<?php
session_start();
require '../functions.php';

$error = false;
$error_message = "";

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    
    // Cek username di database
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password
        if (password_verify($password, $row["password"])) {
            // Set session
            $_SESSION["login"] = true;
            $_SESSION["username"] = $row["username"];
            $_SESSION["role"] = $row["role"];
            $_SESSION["user_id"] = $row["id"];
            
            // Redirect berdasarkan role
            if ($row["role"] == "admin") {
                header("Location: ../index.php");
                exit;
            } else {
                header("Location: ../user/index1.php");
                exit;
            }
        } else {
            $error = true;
            $error_message = "Password salah!";
        }
    } else {
        $error = true;
        $error_message = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../tampilan.css">
    <style>
        .error-box {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }
        .container {
            max-width: 400px;
            margin: 50px auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        
        <?php if($error): ?>
            <div class="error-box">
                <?= $error_message; ?>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <input type="text" name="username" placeholder="Username" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <button type="submit" name="login">Login</button>
        </form>
        
        <br>
        <a href="../register/index.php">Belum punya akun? Daftar</a>
    </div>
</body>
</html>