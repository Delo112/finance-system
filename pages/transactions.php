<?php

require_once "../auth/check.php";
require_once "../config/db.php";

/*
|--------------------------------------------------------------------------
| Ambil daftar akun
|--------------------------------------------------------------------------
*/

$accounts = $pdo->query("
SELECT *
FROM accounts
ORDER BY code ASC
")->fetchAll();

/*
|--------------------------------------------------------------------------
| Simpan transaksi
|--------------------------------------------------------------------------
*/

if(isset($_POST["save"])){

    $amount = (float)$_POST["amount"];

    if($amount > 0){

        $stmt = $pdo->prepare("
        INSERT INTO transactions(
            transaction_date,
            reference_no,
            description,
            type,
            account_id,
            amount,
            created_by
        )
        VALUES(?,?,?,?,?,?,?)
        ");

        $stmt->execute([

            $_POST["date"],
            $_POST["reference"],
            $_POST["description"],
            $_POST["type"],
            $_POST["account"],
            $amount,
            $_SESSION["user_id"]

        ]);

        header(
            "Location: transactions.php?success=1"
        );
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| 5 transaksi terbaru
|--------------------------------------------------------------------------
*/

$recentTransactions = $pdo->query("
SELECT
    t.*,
    a.name AS account_name
FROM transactions t
JOIN accounts a
ON t.account_id = a.id
ORDER BY t.id DESC
LIMIT 5
")->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>

<title>Input Transaksi</title>

<style>

body{
    margin:0;
    background:#f4f6f9;
    font-family:Arial, sans-serif;
}

.header{
    background:#2c3e50;
    color:white;
    padding:20px;
}

.container{
    width:90%;
    max-width:900px;
    margin:30px auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    margin-bottom:25px;
}

.form-group{
    margin-bottom:15px;
}

label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
}

input,
select{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

.btn{
    padding:10px 18px;
    border:none;
    border-radius:5px;
    text-decoration:none;
    cursor:pointer;
    color:white;
}

.btn-save{
    background:#27ae60;
}

.btn-dashboard{
    background:#3498db;
}

.success{
    background:#d4edda;
    color:#155724;
    padding:15px;
    border-radius:5px;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #ddd;
    padding:10px;
}

table th{
    background:#ecf0f1;
}

.badge-income{
    color:green;
    font-weight:bold;
}

.badge-expense{
    color:red;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="header">

    <h1>Sistem Keuangan Perusahaan</h1>

    <p>Input Transaksi</p>

</div>

<div class="container">

    <?php if(isset($_GET["success"])): ?>

        <div class="success">
            ✅ Transaksi berhasil disimpan.
        </div>

    <?php endif; ?>

    <div class="card">

        <h2>Input Transaksi Baru</h2>

        <form method="post">

            <div class="form-group">

                <label>Tanggal Transaksi</label>

                <input
                    type="date"
                    name="date"
                    required
                    value="<?= date('Y-m-d') ?>"
                >

            </div>

            <div class="form-group">

                <label>No Referensi</label>

                <input
                    type="text"
                    name="reference"
                    placeholder="Contoh : INV-001"
                >

            </div>

            <div class="form-group">

                <label>Keterangan</label>

                <input
                    type="text"
                    name="description"
                    placeholder="Masukkan keterangan transaksi"
                >

            </div>

            <div class="form-group">

                <label>Jenis Transaksi</label>

                <select name="type">

                    <option value="income">
                        Pemasukan
                    </option>

                    <option value="expense">
                        Pengeluaran
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Akun</label>

                <select name="account" required>

                    <?php foreach($accounts as $a): ?>

                    <option value="<?= $a['id'] ?>">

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
                    placeholder="Contoh : 5000000"
                    required
                >

            </div>

            <button
                type="submit"
                name="save"
                class="btn btn-save">

                Simpan Transaksi

            </button>

            <a
                href="dashboard.php"
                class="btn btn-dashboard">

                Dashboard

            </a>

        </form>

    </div>

    <div class="card">

        <h2>5 Transaksi Terakhir</h2>

        <table>

            <tr>

                <th>Tanggal</th>
                <th>Referensi</th>
                <th>Jenis</th>
                <th>Akun</th>
                <th>Nominal</th>

            </tr>

            <?php if(count($recentTransactions) > 0): ?>

                <?php foreach($recentTransactions as $row): ?>

                <tr>

                    <td>
                        <?= $row['transaction_date'] ?>
                    </td>

                    <td>
                        <?= $row['reference_no'] ?>
                    </td>

                    <td>

                        <?php if($row['type'] == 'income'): ?>

                            <span class="badge-income">
                                Pemasukan
                            </span>

                        <?php else: ?>

                            <span class="badge-expense">
                                Pengeluaran
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>
                        <?= $row['account_name'] ?>
                    </td>

                    <td>

                        Rp <?= number_format(
                            $row['amount'],
                            0,
                            ",",
                            "."
                        ) ?>

                    </td>

                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="5" align="center">

                        Belum ada transaksi.

                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>