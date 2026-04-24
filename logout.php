<?php
session_start();

// Очищаем все переменные сессии
$_SESSION = array();

// Удаляем куки сессии
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-3600, '/');
}

// Удаляем все куки сайта
if (isset($_SERVER['HTTP_COOKIE'])) {
    $cookies = explode(';', $_SERVER['HTTP_COOKIE']);
    foreach($cookies as $cookie) {
        $parts = explode('=', $cookie);
        $name = trim($parts[0]);
        setcookie($name, '', time()-3600, '/');
    }
}

// Уничтожаем сессию
session_destroy();

// Перенаправляем на главную
header("Location: /лаба4сайт/index.php");
exit;
?>