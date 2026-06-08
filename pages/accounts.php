<?php

require_once "../auth/check.php";
require_once "../config/db.php";

$data = $pdo->query(
"SELECT * FROM accounts
ORDER BY code ASC"
)->fetchAll();
?>

<!DOCTYPE html>
<html>
<body>

<h2>Daftar Akun</h2>

<table border="1">

<tr>
<th>Kode</th>
<th>Nama</th>
<th>Tipe</th>
</tr>

<?php foreach($data as $row): ?>

<tr>
<td><?= $row["code"] ?></td>
<td><?= $row["name"] ?></td>
<td><?= $row["type"] ?></td>
</tr>

<?php endforeach; ?>

</table>

</body>
</html>