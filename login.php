<?php
require "config.php";
session_start();
$login_message = "";

if (isset($_SESSION['is_login'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
$hash_password = hash("sha256", $password);
   
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
    $stmt->execute([
        'username' => $username,
        'password' =>  $hash_password
    ]);

    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($data) {
        $_SESSION["username"] = $data['username'];
        $_SESSION["is_login"] = true;
        header("Location: index.php");
        exit;
    } else {
        $login_message = "Akun tidak ada";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        img{
          align-items: center;
          justify-content: center
            
        };
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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

    <i><?= $login_message ?></i>
    <h2>Masuk Akun</h2>
    <form action="login.php" method="post">
        <input type="text" placeholder="username" name="username" required>
        <input type="password" placeholder="password" name="password" required>
        <button type="submit" name="login">Masuk</button>
    </form>

    <?php include "layout/footer.html" ?>
</body>
</html>
