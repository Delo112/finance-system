<?php

require_once "../auth/check.php";
require_once "../config/db.php";

$accounts = $pdo->query(
    "SELECT * FROM accounts ORDER BY code ASC"
)->fetchAll();

$sql = "
SELECT
    t.*,
    a.name AS account_name
FROM transactions t
JOIN accounts a
ON t.account_id = a.id
WHERE 1=1
";

$params = [];

if(!empty($_GET['date'])){
    $sql .= " AND t.transaction_date = ? ";
    $params[] = $_GET['date'];
}

if(!empty($_GET['month'])){
    $sql .= " AND MONTH(t.transaction_date) = ? ";
    $params[] = $_GET['month'];
}

if(!empty($_GET['year'])){
    $sql .= " AND YEAR(t.transaction_date) = ? ";
    $params[] = $_GET['year'];
}

if(!empty($_GET['type'])){
    $sql .= " AND t.type = ? ";
    $params[] = $_GET['type'];
}

if(!empty($_GET['account'])){
    $sql .= " AND t.account_id = ? ";
    $params[] = $_GET['account'];
}

$sql .= " ORDER BY t.id DESC ";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$data = $stmt->fetchAll();

$totalIncome = 0;
$totalExpense = 0;

foreach($data as $row){

    if($row['type'] == 'income'){
        $totalIncome += $row['amount'];
    }else{
        $totalExpense += $row['amount'];
    }
}

$saldo = $totalIncome - $totalExpense;

?>

<!DOCTYPE html>
<html>
<head>
<title>Riwayat Transaksi</title>

<style>
.action-edit{
    background:#f39c12;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
    margin-right:5px;
}

.action-delete{
    background:#e74c3c;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
}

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
    width:95%;
    max-width:1400px;
    margin:20px auto;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
    margin-bottom:20px;
}

.filter-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

input,
select{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

.stats{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.stat-box{
    flex:1;
    min-width:220px;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.stat-title{
    color:#666;
    font-size:14px;
}

.stat-value{
    margin-top:10px;
    font-size:24px;
    font-weight:bold;
}

.btn{
    padding:10px 15px;
    border:none;
    border-radius:5px;
    text-decoration:none;
    cursor:pointer;
}

.btn-filter{
    background:#3498db;
    color:white;
}

.btn-reset{
    background:#e74c3c;
    color:white;
}

.btn-dashboard{
    background:#27ae60;
    color:white;
    padding:10px 15px;
    border-radius:5px;
    text-decoration:none;
}

.table-wrapper{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#34495e;
    color:white;
}

table th,
table td{
    padding:12px;
    border:1px solid #ddd;
}

table tr:nth-child(even){
    background:#f9f9f9;
}

.badge-income{
    background:#d4edda;
    color:#155724;
    padding:5px 10px;
    border-radius:20px;
}

.badge-expense{
    background:#f8d7da;
    color:#721c24;
    padding:5px 10px;
    border-radius:20px;
}

.income{
    color:green;
    font-weight:bold;
}

.expense{
    color:red;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="header">

    <h1>Riwayat Transaksi</h1>

    <a
        href="dashboard.php"
        class="btn-dashboard">

        ← Dashboard

    </a>

</div>

<div class="container">

<div class="card">

<h2>Filter Transaksi</h2>

<form method="GET">

<div class="filter-grid">

<div>
<label>Tanggal</label>
<input
type="date"
name="date"
value="<?= $_GET['date'] ?? '' ?>">
</div>

<div>
<label>Bulan</label>

<select name="month">

<option value="">
Semua Bulan
</option>

<?php for($i=1;$i<=12;$i++): ?>

<option
value="<?= $i ?>"
<?= (($_GET['month'] ?? '') == $i) ? 'selected' : '' ?>>

<?= $i ?>

</option>

<?php endfor; ?>

</select>

</div>

<div>
<label>Tahun</label>

<input
type="number"
name="year"
placeholder="2026"
value="<?= $_GET['year'] ?? '' ?>">

</div>

<div>
<label>Jenis</label>

<select name="type">

<option value="">
Semua Jenis
</option>

<option
value="income"
<?= (($_GET['type'] ?? '') == 'income') ? 'selected' : '' ?>>
Pemasukan
</option>

<option
value="expense"
<?= (($_GET['type'] ?? '') == 'expense') ? 'selected' : '' ?>>
Pengeluaran
</option>

</select>

</div>

<div>
<label>Akun</label>

<select name="account">

<option value="">
Semua Akun
</option>

<?php foreach($accounts as $a): ?>

<option
value="<?= $a['id'] ?>"
<?= (($_GET['account'] ?? '') == $a['id']) ? 'selected' : '' ?>>

<?= $a['code'] ?> - <?= $a['name'] ?>

</option>

<?php endforeach; ?>

</select>

</div>

</div>

<br>

<button
type="submit"
class="btn btn-filter">

Filter

</button>

<a
href="transaction_history.php"
class="btn btn-reset">

Reset

</a>

</form>

</div>

<div class="stats">

<div class="stat-box">
<div class="stat-title">Total Pemasukan</div>
<div class="stat-value">
Rp <?= number_format($totalIncome,0,",",".") ?>
</div>
</div>

<div class="stat-box">
<div class="stat-title">Total Pengeluaran</div>
<div class="stat-value">
Rp <?= number_format($totalExpense,0,",",".") ?>
</div>
</div>

<div class="stat-box">
<div class="stat-title">Saldo</div>
<div class="stat-value">
Rp <?= number_format($saldo,0,",",".") ?>
</div>
</div>

<div class="stat-box">
<div class="stat-title">Jumlah Data</div>
<div class="stat-value">
<?= count($data) ?>
</div>
</div>

</div>

<div class="card">

<h2>Data Transaksi</h2>

<div class="table-wrapper">

<table>

<tr>
<th>ID</th>
<th>Tanggal</th>
<th>Referensi</th>
<th>Keterangan</th>
<th>Jenis</th>
<th>Akun</th>
<th>Nominal</th>
<th>Aksi</th>
</tr>

<?php if(count($data) > 0): ?>

<?php foreach($data as $row): ?>

<tr>

<td><?= $row["id"] ?></td>

<td><?= $row["transaction_date"] ?></td>

<td><?= $row["reference_no"] ?></td>

<td><?= $row["description"] ?></td>

<td>

<?php if($row["type"] == "income"): ?>

<span class="badge-income">
Pemasukan
</span>

<?php else: ?>

<span class="badge-expense">
Pengeluaran
</span>

<?php endif; ?>

</td>

<td><?= $row["account_name"] ?></td>

<td>

<?php if($row["type"] == "income"): ?>

<span class="income">
+ Rp <?= number_format($row["amount"],0,",",".") ?>
</span>

<?php else: ?>

<span class="expense">
- Rp <?= number_format($row["amount"],0,",",".") ?>
</span>

<?php endif; ?>

</td>
<td>

<a
href="verify_token.php?action=edit&id=<?= $row['id'] ?>"
class="action-edit">

✏ Edit

</a>

<a
href="verify_token.php?action=delete&id=<?= $row['id'] ?>"
class="action-delete"
onclick="return confirm('Yakin ingin menghapus transaksi ini?')">

🗑 Hapus

</a>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="8" align="center">

Tidak ada data transaksi

</td>

</tr>

<?php endif; ?>

</table>

</div>

</div>

</div>

</body>
</html>