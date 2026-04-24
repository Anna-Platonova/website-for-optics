<?php
// Adm/logout.php - выход из админ-панели
session_start();
$_SESSION = array();
session_destroy();
header("Location: admin_login.php");
exit;
?>