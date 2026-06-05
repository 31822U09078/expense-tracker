<?php
require_once 'config/database.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}


$id = $_GET['id'];

if (deleteTransaction($conn, $id)) {
    $_SESSION['message'] = "Transaction deleted successfully!";
    $_SESSION['message_type'] = "success";
} else {
    $_SESSION['message'] = "Error deleting transaction!";
    $_SESSION['message_type'] = "danger";
}

header("Location: transactions.php");
exit();
?>