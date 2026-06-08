<?php

require_once "../auth/check.php";
require_once "../config/db.php";

/*
|--------------------------------------------------------------------------
| Statistik Keuangan
|--------------------------------------------------------------------------
*/

$totalIncome = $pdo->query("
SELECT IFNULL(SUM(amount),0)
FROM transactions
WHERE type='income'
")->fetchColumn();

$totalExpense = $pdo->query("
SELECT IFNULL(SUM(amount),0)
FROM transactions
WHERE type='expense'
")->fetchColumn();

$balance = $totalIncome - $totalExpense;

$totalTransactions = $pdo->query("
SELECT COUNT(*)
FROM transactions
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| 5 Transaksi Terbaru
|--------------------------------------------------------------------------
*/

$latestTransactions = $pdo->query("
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

<title>Dashboard</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:0;
}

.header{
    background:#2c3e50;
    color:white;
    padding:20px;
}

.container{
    padding:20px;
}

.menu{
    margin-bottom:20px;
}

.menu a{
    text-decoration:none;
    padding:10px 15px;
    background:#3498db;
    color:white;
    border-radius:5px;
    margin-right:10px;
}

.cards{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:20px;
    min-width:220px;
    border-radius:8px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

.card h3{
    margin:0;
    font-size:16px;
    color:#666;
}

.card p{
    margin-top:15px;
    font-size:24px;
    font-weight:bold;
}

.section{
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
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
    background:#f0f0f0;
}

</style>

</head>

<body>

<div class="header">

    <h1>Sistem Keuangan Perusahaan</h1>

    <p>
        Dashboard Statistik
        |
        <?= date('d F Y') ?>
    </p>

</div>

<div class="container">

    <div class="menu">

        <a href="accounts.php">
            Akun
        </a>

        <a href="transactions.php">
            Input Transaksi
        </a>

        <a href="transaction_history.php">
            Riwayat Transaksi
        </a>

        <a href="reports.php">
            Laporan
        </a>

        <a href="../auth/logout.php">
            Logout
        </a>

    </div>

    <div class="cards">

        <div class="card">

            <h3>Total Pemasukan</h3>

            <p>
                Rp <?= number_format(
                    $totalIncome,
                    0,
                    ",",
                    "."
                ) ?>
            </p>

        </div>

        <div class="card">

            <h3>Total Pengeluaran</h3>

            <p>
                Rp <?= number_format(
                    $totalExpense,
                    0,
                    ",",
                    "."
                ) ?>
            </p>

        </div>

        <div class="card">

            <h3>Saldo</h3>

            <p>
                Rp <?= number_format(
                    $balance,
                    0,
                    ",",
                    "."
                ) ?>
            </p>

        </div>

        <div class="card">

            <h3>Jumlah Transaksi</h3>

            <p>
                <?= $totalTransactions ?>
            </p>

        </div>

    </div>

    <div class="section">

        <h2>5 Transaksi Terbaru</h2>

        <table>

            <tr>

                <th>Tanggal</th>
                <th>Referensi</th>
                <th>Keterangan</th>
                <th>Jenis</th>
                <th>Akun</th>
                <th>Nominal</th>

            </tr>

            <?php if(count($latestTransactions) > 0): ?>

                <?php foreach($latestTransactions as $row): ?>

                <tr>

                    <td>
                        <?= $row['transaction_date'] ?>
                    </td>

                    <td>
                        <?= $row['reference_no'] ?>
                    </td>

                    <td>
                        <?= $row['description'] ?>
                    </td>

                    <td>
                        <?= ucfirst($row['type']) ?>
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

                    <td colspan="6" align="center">
                        Belum ada transaksi
                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>