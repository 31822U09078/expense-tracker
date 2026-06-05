<?php
require_once 'config/database.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}


$id = $_GET['id'];

if (deleteCategory($conn, $id)) {
    $_SESSION['message'] = "Category deleted successfully!";
    $_SESSION['message_type'] = "success";
} else {
    $_SESSION['message'] = "Cannot delete category with existing transactions!";
    $_SESSION['message_type'] = "danger";
}

header("Location: categories.php");
exit();
?>