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

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
SELECT *
FROM transactions
WHERE id = ?
");

$stmt->execute([$id]);

$data = $stmt->fetch();
$transaction = $data;

if(!$data){
    die("Data tidak ditemukan");
}

$accounts = $pdo->query("
SELECT *
FROM accounts
ORDER BY code
")->fetchAll();

if(isset($_POST['update'])){

    $stmt = $pdo->prepare("
    UPDATE transactions
    SET
        transaction_date=?,
        reference_no=?,
        description=?,
        type=?,
        account_id=?,
        amount=?
    WHERE id=?
    ");

    $stmt->execute([

        $_POST['date'],
        $_POST['reference'],
        $_POST['description'],
        $_POST['type'],
        $_POST['account'],
        $_POST['amount'],
        $id

    ]);

    unset($_SESSION['token_verified']);

header(
"Location: transaction_history.php?updated=1"
);
exit;
}
?>

<!DOCTYPE html>
<html>
<style>
    body{
    margin:0;
    background:#f4f6f9;
    font-family:Arial,sans-serif;
}

.header{
    background:#2c3e50;
    color:white;
    padding:20px;
}

.container{
    max-width:900px;
    margin:30px auto;
}

.card{
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#444;
}

input,
select{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:6px;
    box-sizing:border-box;
    font-size:14px;
}

input:focus,
select:focus{
    outline:none;
    border-color:#3498db;
}

.button-group{
    display:flex;
    gap:10px;
    margin-top:20px;
}

.btn{
    padding:12px 20px;
    border:none;
    border-radius:6px;
    text-decoration:none;
    cursor:pointer;
    font-size:14px;
    font-weight:bold;
}

.btn-update{
    background:#27ae60;
    color:white;
}

.btn-update:hover{
    background:#229954;
}

.btn-cancel{
    background:#e74c3c;
    color:white;
}

.btn-cancel:hover{
    background:#c0392b;
}

.info-box{
    background:#ecf0f1;
    padding:15px;
    border-radius:6px;
    margin-bottom:20px;
    color:#555;
}
</style>
<head>
<title>Edit Transaksi</title>
</head>
<body>

<div class="header">

    <h1>Edit Transaksi</h1>

    <p>Perbarui data transaksi yang telah disimpan</p>

</div>

<div class="container">

    <div class="card">

        <div class="info-box">

            ID Transaksi :
            <strong>
                #<?= $transaction['id'] ?>
            </strong>

        </div>

        <form method="post">

            <div class="form-group">

                <label>Tanggal Transaksi</label>

                <input
                    type="date"
                    name="date"
                    value="<?= $transaction['transaction_date'] ?>"
                    required>

            </div>

            <div class="form-group">

                <label>No Referensi</label>

                <input
                    type="text"
                    name="reference"
                    value="<?= htmlspecialchars($transaction['reference_no']) ?>">

            </div>

            <div class="form-group">

                <label>Keterangan</label>

                <input
                    type="text"
                    name="description"
                    value="<?= htmlspecialchars($transaction['description']) ?>">

            </div>

            <div class="form-group">

                <label>Jenis Transaksi</label>

                <select name="type">

                    <option
                    value="income"
                    <?= $transaction['type']=='income' ? 'selected' : '' ?>>

                        Pemasukan

                    </option>

                    <option
                    value="expense"
                    <?= $transaction['type']=='expense' ? 'selected' : '' ?>>

                        Pengeluaran

                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Akun</label>

                <select name="account">

                    <?php foreach($accounts as $a): ?>

                    <option
                    value="<?= $a['id'] ?>"
                    <?= $transaction['account_id']==$a['id'] ? 'selected' : '' ?>>

                        <?= $a['code'] ?>
                        -
                        <?= $a['name'] ?>

                    </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label>Nominal (Rp)</label>

                <input
                    type="number"
                    name="amount"
                    min="1"
                    value="<?= $transaction['amount'] ?>"
                    required>

            </div>

            <div class="button-group">

                <button
                    type="submit"
                    name="update"
                    class="btn btn-update">

                    💾 Update Transaksi

                </button>

                <a
                    href="transaction_history.php"
                    class="btn btn-cancel">

                    ❌ Batal

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>