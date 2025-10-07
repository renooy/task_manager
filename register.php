<?php
require "config.php";
session_start();

$register_message = "";

if (isset($_SESSION['is_login'])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $hash_password = hash("sha256", $password);

    try {
     
        $check = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $check->execute(['username' => $username]);

        if ($check->fetch()) {
            $register_message = "Username sudah digunakan";
        } else {
         
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
            $stmt->execute([
                'username' => $username,
                'password' => $hash_password
            ]);
            $register_message = "Daftar akun berhasil, silakan login";
        }

    } catch (PDOException $e) {
        $register_message = "Terjadi kesalahan: " . $e->getMessage();
    }
    header("Location:login.php");   
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun</title>
</head>
<body>
   <header class="header">
        <nav class="nav">
            <ul class="nav-list">
                <li class="nav-item"><a href="login.php">Login</a></li>
                <li class="nav-item"><a href="register.php">Register</a></li>
            </ul>
        </nav>
   </header> 

    <h2>Daftar Akun</h2>
    <i><?= $register_message ?></i>
    <form action="register.php" method="post">
        <input type="text" placeholder="username" name="username" required>
        <input type="password" placeholder="password" name="password" required>
        <button type="submit" name="register">Daftar</button>
    </form>
     <?php include "layout/footer.html" ?>
</body>
</html>
