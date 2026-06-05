<?php
require_once 'config/database.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}


$transactions = getAllTransactions($conn, 10000, 0);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="expenses_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Date', 'Type', 'Category', 'Amount', 'Description']);

foreach ($transactions as $transaction) {
    fputcsv($output, [
        $transaction['date'],
        $transaction['type'],
        $transaction['category'],
        $transaction['amount'],
        $transaction['description']
    ]);
}

fclose($output);
exit();
?>