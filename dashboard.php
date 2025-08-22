<?php
session_start();

if(!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

// Pastikan ada data user
if (!isset($_SESSION["register_user"])) {
    $_SESSION["register_user"] = [
        ["username" => "admin", "password" => "12345", "role" => "admin"],
        ["username" => "andika", "password" => "12345", "role" => "user"]
    ];
}

// Tambah user (hanya admin)
if(isset($_POST["add_user"]) && $_SESSION["role"] === "admin") {
    $newUser = [
        "username" => $_POST["new_username"],
        "password" => $_POST["new_password"],
        "role"     => $_POST["new_role"]
    ];
    $_SESSION["register_user"][] = $newUser;
}

// Update user (hanya admin)
if(isset($_POST["update_user"]) && $_SESSION["role"] === "admin") {
    $index = $_POST["index"];
    $_SESSION["register_user"][$index]["username"] = $_POST["edit_username"];
    $_SESSION["register_user"][$index]["password"] = $_POST["edit_password"];
    $_SESSION["register_user"][$index]["role"] = $_POST["edit_role"];
}

// Hapus user (hanya admin)
if(isset($_GET["delete"]) && $_SESSION["role"] === "admin") {
    $index = $_GET["delete"];
    unset($_SESSION["register_user"][$index]);
    $_SESSION["register_user"] = array_values($_SESSION["register_user"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
<div class="container">
    <h2>Selamat Datang, <?= $_SESSION["username"] ?> (Role: <?= $_SESSION["role"] ?>)</h2>
    
    <div class="card">
        <h3>Daftar User</h3>
        <table>
            <tr>
                <th>Username</th>
                <th>Password</th>
                <th>Role</th>
                <?php if($_SESSION["role"] === "admin") echo "<th>Aksi</th>"; ?>
            </tr>
            <?php foreach($_SESSION["register_user"] as $index => $user): ?>
            <tr>
                <td><?= $user['username'] ?></td>
                <td><?= $user['password'] ?></td>
                <td><?= $user['role'] ?></td>
                <?php if($_SESSION["role"] === "admin"): ?>
                <td>
                    <a href="?delete=<?= $index ?>" onclick="return confirm('Yakin mau hapus?')">Hapus</a> |
                    <a href="?edit=<?= $index ?>">Edit</a>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <?php if($_SESSION["role"] === "admin"): ?>
    <div class="card">
        <h3>Tambah User Baru</h3>
        <form method="POST">
            <input type="text" name="new_username" placeholder="Username" required>
            <input type="password" name="new_password" placeholder="Password" required>
            <select name="new_role">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" name="add_user">Tambah User</button>
        </form>
    </div>

    <?php if(isset($_GET["edit"])): 
        $index = $_GET["edit"];
        $editUser = $_SESSION["register_user"][$index];
    ?>
    <div class="card">
        <h3>Edit User</h3>
        <form method="POST">
            <input type="hidden" name="index" value="<?= $index ?>">
            <input type="text" name="edit_username" value="<?= $editUser['username'] ?>" required>
            <input type="text" name="edit_password" value="<?= $editUser['password'] ?>" required>
            <select name="edit_role">
                <option value="user" <?= ($editUser['role'] === 'user' ? 'selected' : '') ?>>User</option>
                <option value="admin" <?= ($editUser['role'] === 'admin' ? 'selected' : '') ?>>Admin</option>
            </select>
            <button type="submit" name="update_user">Update</button>
        </form>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <a class="logout" href="logout.php">Logout</a>
</div>
</body>
</html>
