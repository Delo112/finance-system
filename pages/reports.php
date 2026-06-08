<?php

require_once "../auth/check.php";
require_once "../config/db.php";

/*
|--------------------------------------------------------------------------
| Filter Periode
|--------------------------------------------------------------------------
*/

$startDate = $_GET['start_date'] ?? '';
$endDate   = $_GET['end_date'] ?? '';

$where = "";
$params = [];

if(!empty($startDate) && !empty($endDate)){

    $where = "
    WHERE transaction_date
    BETWEEN ? AND ?
    ";

    $params[] = $startDate;
    $params[] = $endDate;
}

/*
|--------------------------------------------------------------------------
| Total Income
|--------------------------------------------------------------------------
*/

$sqlIncome = "
SELECT IFNULL(SUM(amount),0)
FROM transactions
WHERE type='income'
";

if($where){
    $sqlIncome = "
    SELECT IFNULL(SUM(amount),0)
    FROM transactions
    WHERE type='income'
    AND transaction_date BETWEEN ? AND ?
    ";
}

$stmt = $pdo->prepare($sqlIncome);
$stmt->execute($params);

$totalIncome = $stmt->fetchColumn();

/*
|--------------------------------------------------------------------------
| Total Expense
|--------------------------------------------------------------------------
*/

$sqlExpense = "
SELECT IFNULL(SUM(amount),0)
FROM transactions
WHERE type='expense'
";

if($where){
    $sqlExpense = "
    SELECT IFNULL(SUM(amount),0)
    FROM transactions
    WHERE type='expense'
    AND transaction_date BETWEEN ? AND ?
    ";
}

$stmt = $pdo->prepare($sqlExpense);
$stmt->execute($params);

$totalExpense = $stmt->fetchColumn();

$profit = $totalIncome - $totalExpense;

/*
|--------------------------------------------------------------------------
| Jumlah Transaksi
|--------------------------------------------------------------------------
*/

$sqlCount = "
SELECT COUNT(*)
FROM transactions
";

if($where){
    $sqlCount .= "
    WHERE transaction_date
    BETWEEN ? AND ?
    ";
}

$stmt = $pdo->prepare($sqlCount);
$stmt->execute($params);

$totalTransactions = $stmt->fetchColumn();

/*
|--------------------------------------------------------------------------
| Ringkasan Per Akun
|--------------------------------------------------------------------------
*/

$sqlAccounts = "
SELECT
    a.code,
    a.name,
    IFNULL(SUM(t.amount),0) total
FROM accounts a
LEFT JOIN transactions t
ON a.id = t.account_id
";

if($where){

    $sqlAccounts .= "
    AND t.transaction_date
    BETWEEN ? AND ?
    ";
}

$sqlAccounts .= "
GROUP BY a.id
ORDER BY a.code
";

$stmt = $pdo->prepare($sqlAccounts);
$stmt->execute($params);

$accountSummary = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Detail Transaksi
|--------------------------------------------------------------------------
*/

$sqlTransactions = "
SELECT
    t.*,
    a.name AS account_name
FROM transactions t
JOIN accounts a
ON a.id = t.account_id
";

if($where){

    $sqlTransactions .= "
    WHERE t.transaction_date
    BETWEEN ? AND ?
    ";
}

$sqlTransactions .= "
ORDER BY t.transaction_date DESC
";

$stmt = $pdo->prepare($sqlTransactions);
$stmt->execute($params);

$transactions = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>

<title>Laporan Keuangan</title>

<style>

body{
    font-family: Arial, sans-serif;
    margin:40px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

table,th,td{
    border:1px solid #ccc;
}

th,td{
    padding:10px;
}

th{
    background:#f5f5f5;
}

.card{
    border:1px solid #ddd;
    padding:15px;
    margin-bottom:20px;
}

.summary{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.box{
    border:1px solid #ddd;
    padding:15px;
    min-width:220px;
}

@media print{

    .no-print{
        display:none;
    }

}

</style>

</head>
<body>

<h1>Laporan Keuangan Perusahaan</h1>

<div class="no-print">

<form method="GET">

    <strong>Periode Laporan</strong>

    <br><br>

    Tanggal Awal :

    <input
        type="date"
        name="start_date"
        value="<?= $startDate ?>"
    >

    Tanggal Akhir :

    <input
        type="date"
        name="end_date"
        value="<?= $endDate ?>"
    >

    <button type="submit">
        Tampilkan
    </button>

    <a href="reports.php">
        Reset
    </a>

    <button
        type="button"
        onclick="window.print()">
        Cetak Laporan
    </button>

</form>

<br>

<a href="dashboard.php">
    Kembali ke Dashboard
</a>

</div>

<hr>

<h2>Ringkasan Keuangan</h2>

<div class="summary">

    <div class="box">

        <strong>Total Pemasukan</strong>

        <br><br>

        Rp <?= number_format(
            $totalIncome,
            0,
            ",",
            "."
        ) ?>

    </div>

    <div class="box">

        <strong>Total Pengeluaran</strong>

        <br><br>

        Rp <?= number_format(
            $totalExpense,
            0,
            ",",
            "."
        ) ?>

    </div>

    <div class="box">

        <strong>Laba / Rugi</strong>

        <br><br>

        Rp <?= number_format(
            $profit,
            0,
            ",",
            "."
        ) ?>

    </div>

    <div class="box">

        <strong>Jumlah Transaksi</strong>

        <br><br>

        <?= $totalTransactions ?>

    </div>

</div>

<h2>Ringkasan Per Akun</h2>

<table>

<tr>
    <th>Kode</th>
    <th>Nama Akun</th>
    <th>Total</th>
</tr>

<?php foreach($accountSummary as $row): ?>

<tr>

<td><?= $row['code'] ?></td>

<td><?= $row['name'] ?></td>

<td>
Rp <?= number_format(
    $row['total'],
    0,
    ",",
    "."
) ?>
</td>

</tr>

<?php endforeach; ?>

</table>

<h2>Detail Transaksi</h2>

<table>

<tr>

<th>Tanggal</th>
<th>Referensi</th>
<th>Keterangan</th>
<th>Jenis</th>
<th>Akun</th>
<th>Nominal</th>

</tr>

<?php foreach($transactions as $row): ?>

<tr>

<td><?= $row['transaction_date'] ?></td>

<td><?= $row['reference_no'] ?></td>

<td><?= $row['description'] ?></td>

<td><?= ucfirst($row['type']) ?></td>

<td><?= $row['account_name'] ?></td>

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

</table>

</body>
</html>