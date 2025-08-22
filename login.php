<?php
session_start();


if (!isset($_SESSION["register_user"])) {
    $_SESSION["register_user"] = [
        ["username" => "Admin", "password" => "12345", "role" => "admin"],
        ["username" => "User", "password" => "246810", "role" => "user"]
    ];
}


    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $inputUsername = $_POST["username"];
        $inputPassword = $_POST["password"];

if(isset($_SESSION["register_user"]))
    foreach ($_SESSION["register_user"] as $user) {
        if ($user["username"] === $inputUsername && $user["password"] === $inputPassword) {
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];
                header("Location: dashboard.php");
                exit;
    }
}
echo "Gagal periksa input dan coba lagi";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
    <h2>Login form</h2>
    <form method="POST" action="">
        <label for="">username</label><br>
        <input type="text" name="username" required><br><br>

        <label for="">password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">
        Login
        </button>
    </form>
    <p>Belum punya akun daftar disini <a href="registrasi.php">Daftar disini</a></p>
    </div>
</body>
</html>