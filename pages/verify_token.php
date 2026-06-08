<?php


require_once "../auth/check.php";
require_once "../config/security.php";

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

$error = '';

if(isset($_POST['verify'])){

    $token = trim($_POST['token']);

    if($token === ADMIN_TOKEN){

        $_SESSION['token_verified'] = true;

        if($action == 'edit'){

            header(
                "Location: transaction_edit.php?id=$id"
            );
            exit;

        }

        if($action == 'delete'){

            header(
                "Location: transaction_delete.php?id=$id"
            );
            exit;

        }

    }else{

        $error = "Token salah!";

    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Verifikasi Token</title>

<style>

body{
    margin:0;
    background:#f4f6f9;
    font-family:Arial,sans-serif;
}

.card{
    width:450px;
    margin:100px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

h2{
    margin-top:0;
}

input{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:6px;
    box-sizing:border-box;
}

button{
    width:100%;
    margin-top:15px;
    padding:12px;
    background:#3498db;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

.error{
    margin-top:15px;
    color:#e74c3c;
    font-weight:bold;
}

.back{
    display:block;
    margin-top:15px;
    text-align:center;
    text-decoration:none;
}

</style>

</head>

<body>

<div class="card">

<h2>🔐 Verifikasi Keamanan</h2>

<p>
Masukkan token keamanan untuk melanjutkan.
</p>

<form method="post">

<input
type="password"
name="token"
placeholder="Masukkan Token"
required>

<button
type="submit"
name="verify">

Verifikasi

</button>

</form>

<?php if($error): ?>

<div class="error">
<?= $error ?>
</div>

<?php endif; ?>

<a
href="transaction_history.php"
class="back">

Kembali

</a>

</div>

</body>
</html>