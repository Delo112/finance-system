<?php

require_once "../auth/check.php";
if(
    !isset($_SESSION['token_verified']) ||
    $_SESSION['token_verified'] !== true
){
    header("Location: transaction_history.php");
    exit;
}
require_once "../config/db.php";

if(!isset($_GET['id'])){
    header("Location: transaction_history.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("
DELETE FROM transactions
WHERE id = ?
");

$stmt->execute([$id]);

unset($_SESSION['token_verified']);

header(
"Location: transaction_history.php?deleted=1"
);
exit;