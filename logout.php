<?php
require_once 'config/database.php';
logoutUser();
header("Location: login.php");
exit();
?>