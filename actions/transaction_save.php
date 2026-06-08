<?php
require_once "../auth/check.php";
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['transaction_date'];
    $reference_no = $_POST['reference_no'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $account_id = $_POST['account_id'];
    $amount = $_POST['amount'];
    $created_by = $_SESSION['user_id'];

    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare("INSERT INTO transactions 
            (transaction_date, reference_no, description, type, account_id, amount, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$date, $reference_no, $description, $type, $account_id, $amount, $created_by]);

        $transaction_id = $pdo->lastInsertId();

        if ($type === 'income') {
            $debit = 0;
            $credit = $amount;
        } else {
            $debit = $amount;
            $credit = 0;
        }

        $stmt2 = $pdo->prepare("INSERT INTO journal_entries 
            (transaction_id, account_id, debit, credit) VALUES (?, ?, ?, ?)");
        $stmt2->execute([$transaction_id, $account_id, $debit, $credit]);

        $pdo->commit();
        header("Location: ../pages/transactions.php?success=1");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Gagal menyimpan transaksi: " . $e->getMessage());
    }
}
?>