<?php
session_start();

if($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];


    $_SESSION["register_user"] [] = [
    "username" => $username,
    "password" => $password,
    "role" => "user" 
];


    echo "Registrasi berhasil <a href='login.php'>Login disini</a>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
    <h2>Registrasi</h2>
    <form method="POST">
        <label for="">username</label><br>
        <input type="text" name="username" required><br><br>

        <label for="">password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Registrasi</button>
    </form>
      <p>Udah punya akun login disini <a href="login.php">Login disini</a></p>
</div>
</body>
</html>