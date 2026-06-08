<?php

session_start();
require_once "../config/db.php";

$error = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE username=?"
    );

    $stmt->execute([$username]);

    $user = $stmt->fetch();

    if($user && password_verify($password,$user["password"])){

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];

        header("Location: ../pages/dashboard.php");
        exit;

    }else{
        $error = "Login gagal";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Login</h2>

<form method="post">

<input
type="text"
name="username"
placeholder="Username"
required>

<br><br>

<input
type="password"
name="password"
placeholder="Password"
required>

<br><br>

<button type="submit">
Login
</button>

</form>

<?= $error ?>

</body>
</html>