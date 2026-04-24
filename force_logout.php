<?php
session_start();

// Полная очистка
$_SESSION = array();

// Удаляем все возможные куки
setcookie(session_name(), '', time()-3600, '/');
setcookie('PHPSESSID', '', time()-3600, '/');
setcookie('my_inside', '', time()-3600, '/');

session_destroy();

// Перенаправление
header("Location: index.php");
exit;
?>